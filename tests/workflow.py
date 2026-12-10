"""Run against a fresh local installation with the sample student account.

Usage: python tests/workflow.py http://localhost/course-feedback/index.php
The script creates one feedback entry, edits it and deletes it. Use a test database.
"""
from html.parser import HTMLParser
from http.cookiejar import CookieJar
from urllib.error import HTTPError
from urllib.parse import parse_qs, urlencode, urlsplit
from urllib.request import HTTPCookieProcessor, ProxyHandler, build_opener
import json
import sys


class Page(HTMLParser):
    def __init__(self, body):
        super().__init__(convert_charrefs=True)
        self.inputs = {}
        self.links = []
        self.text = []
        self.options = []
        self.current_select = None
        self.feed(body)

    def handle_starttag(self, tag, attributes):
        attrs = dict(attributes)
        if tag == "input" and "name" in attrs:
            self.inputs[attrs["name"]] = attrs.get("value", "")
        elif tag == "a" and "href" in attrs:
            self.links.append(attrs["href"])
        elif tag == "select":
            self.current_select = attrs.get("name")
        elif tag == "option" and self.current_select == "course_id" and attrs.get("value"):
            self.options.append(attrs["value"])

    def handle_endtag(self, tag):
        if tag == "select":
            self.current_select = None

    def handle_data(self, data):
        self.text.append(data)

    def ids(self, action):
        result = []
        for href in self.links:
            query = parse_qs(urlsplit(href).query)
            if query.get("action") == [action] and query.get("id"):
                result.append(query["id"][0])
        return result


def main(base):
    client = build_opener(ProxyHandler({}), HTTPCookieProcessor(CookieJar()))
    results = []

    def visit(action="", data=None, item=None):
        query = {"action": action} if action else {}
        if item is not None:
            query["id"] = item
        url = base + ("?" + urlencode(query) if query else "")
        payload = urlencode(data).encode() if data is not None else None
        try:
            response = client.open(url, payload, timeout=10)
        except HTTPError as error:
            response = error
        with response:
            return response.status, Page(response.read().decode("utf-8"))

    def check(title, expected, actual, passed):
        results.append({"case": title, "expected": expected, "observed": actual, "pass": bool(passed)})
        if not passed:
            print(json.dumps(results, indent=2))
            raise AssertionError(title)

    def send(action, token, fields, item=None):
        return visit(action, {"csrf": token, **fields}, item)

    status, page = visit()
    check("Guest access", "Display sign-in form", f"HTTP {status}; password field present: {'password' in page.inputs}",
          status == 200 and "password" in page.inputs)
    status, page = send("login", page.inputs["csrf"], {"email": "student@example.test", "password": "wrong"})
    check("Incorrect password", "Keep the visitor on the sign-in form", f"HTTP {status}; password field present: {'password' in page.inputs}",
          status < 500 and "password" in page.inputs)
    status, page = send("login", page.inputs["csrf"], {"email": "student@example.test", "password": "CampusDemo42!"})
    check("Student sign-in", "Open the student's feedback workspace", f"HTTP {status}; sign-in form closed",
          status == 200 and "password" not in page.inputs and "csrf" in page.inputs)
    original_ids = set(page.ids("edit"))
    _, form = visit("new")
    token = form.inputs["csrf"]
    if not form.options:
        raise RuntimeError("No available course. Import the sample database into a fresh test installation.")
    fields = {"course_id": form.options[0], "rating": "4", "comment": "The weekly examples clarified how the material fits together."}

    status, _ = send("create", token, {**fields, "comment": "Short"})
    _, page = visit()
    check("Short comment", "Reject entry and retain original count", f"HTTP {status}; record count {len(page.ids('edit'))}",
          status < 500 and set(page.ids("edit")) == original_ids)
    status, _ = send("create", token, {**fields, "rating": "6"})
    _, page = visit()
    check("Rating outside range", "Reject a rating of 6", f"HTTP {status}; record count {len(page.ids('edit'))}",
          status < 500 and set(page.ids("edit")) == original_ids)

    status, page = send("create", token, fields)
    new_ids = set(page.ids("edit")) - original_ids
    check("Create feedback", "One new record in the list", f"HTTP {status}; {len(new_ids)} new record(s)",
          status == 200 and len(new_ids) == 1)
    item = new_ids.pop()
    _, edit = visit("edit", item=item)
    check("Read feedback", "Saved comment shown on the edit screen", "Saved comment found" if fields["comment"] in edit.text else "Comment missing",
          fields["comment"] in edit.text)
    status, _ = send("create", token, fields)
    _, page = visit()
    check("Duplicate feedback", "Keep one response per student and course", f"HTTP {status}; {len(set(page.ids('edit')) - original_ids)} additional record",
          status < 500 and set(page.ids("edit")) == original_ids | {item})
    replacement = "More time for worked exercises would help with revision."
    status, _ = send("update", edit.inputs["csrf"], {**fields, "comment": replacement, "rating": "5"}, item)
    _, edit = visit("edit", item=item)
    check("Update feedback", "New comment survives a fresh read", f"HTTP {status}; saved revised comment: {replacement in edit.text}",
          status == 200 and replacement in edit.text)
    _, confirmation = visit("confirm", item=item)
    _, page = visit()
    check("Open deletion confirmation", "Opening confirmation alone keeps the record", f"Record {item} still listed",
          item in page.ids("edit") and "csrf" in confirmation.inputs)
    status, page = send("delete", confirmation.inputs["csrf"], {}, item)
    check("Delete feedback", "List returns to its original records", f"HTTP {status}; {len(page.ids('edit'))} remaining",
          status == 200 and set(page.ids("edit")) == original_ids)
    status, page = send("logout", page.inputs["csrf"], {})
    _, private = visit("new")
    check("Sign out", "Private form requires a new sign-in", f"HTTP {status}; private route requested password: {'password' in private.inputs}",
          status == 200 and "password" in private.inputs)
    print(json.dumps(results, indent=2))


if __name__ == "__main__":
    main(sys.argv[1] if len(sys.argv) > 1 else "http://127.0.0.1/course-feedback/index.php")

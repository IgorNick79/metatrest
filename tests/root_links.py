"""Check rendered public pages for paths that depend on a removed HTML base tag.
Run: python tests/root_links.py --base-url http://metatrest.local
Only reads pages; never submits forms or fetches manager/action endpoints.
"""
import argparse
from collections import deque
from html.parser import HTMLParser
from urllib.parse import urlsplit
from urllib.request import build_opener, ProxyHandler

parser = argparse.ArgumentParser(description=__doc__)
parser.add_argument('--base-url', required=True)
args = parser.parse_args()
base = args.base_url.rstrip('/')
if urlsplit(base).scheme not in ('http', 'https'):
    parser.error('An HTTP(S) base URL is required')
opener = build_opener(ProxyHandler({}))
pending = deque(['/'])
seen = set()
errors = []

class Links(HTMLParser):
    def handle_starttag(self, tag, attrs):
        if tag == 'base':
            errors.append((path, 'Unexpected base element'))
        for name, value in attrs:
            if name not in ('href', 'src', 'action') or value is None:
                continue
            if value and not value.startswith(('/', '#')) and not urlsplit(value).scheme:
                errors.append((path, tag, name, value))
            if value.startswith('//'):
                errors.append((path, 'Unexpected double-slash URL', tag, name, value))
            if name == 'href' and value.startswith('/') and not value.startswith('//'):
                target = urlsplit(value).path
                if target.startswith(('/assets/', '/manager/', '/includes/')):
                    continue
                if target not in seen and target not in pending:
                    pending.append(target)

while pending:
    if len(seen) >= 100:
        raise SystemExit('Page limit reached; review unexpected crawl expansion')
    path = pending.popleft()
    seen.add(path)
    try:
        with opener.open(base + path, timeout=20) as response:
            if 'text/html' not in response.headers.get('Content-Type', ''):
                continue
            Links().feed(response.read().decode('utf-8', 'replace'))
    except Exception as error:
        errors.append((path, str(error)))
for error in errors:
    print('FAIL', error)
print(f'Checked {len(seen)} public pages; {len(errors)} errors')
raise SystemExit(bool(errors))

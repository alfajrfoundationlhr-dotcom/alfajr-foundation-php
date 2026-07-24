import pathlib
import re
import sys

files = [
    'pages/home.php',
    'includes/header.php',
    'includes/navbar.php',
    'includes/footer.php',
]

for file in files:
    text = pathlib.Path(file).read_text(encoding='utf-8')
    lines = text.splitlines()
    stack = []
    opens = []
    closes = []

    for i, line in enumerate(lines, 1):
        for match in re.finditer(r'<(/?)(div|section|main|header|nav)\b[^>]*>', line, re.I):
            tag = match.group(2).lower()
            is_closing = match.group(1) == '/'
            if is_closing:
                if stack and stack[-1][0] == tag:
                    stack.pop()
                    closes.append((i, tag))
                else:
                    print(f'{file}:{i}: unmatched closing </{tag}>')
                    sys.exit(1)
            else:
                if re.search(r'/\s*>$', match.group(0)):
                    continue
                stack.append((tag, i))
                opens.append((i, tag))

    print(f'{file}: opening_divs={sum(1 for _, tag in opens if tag == "div")}, closing_divs={sum(1 for _, tag in closes if tag == "div")}, remaining={stack}')

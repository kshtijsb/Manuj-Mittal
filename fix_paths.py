import re
import urllib.parse

with open('index.php', 'r', encoding='utf-8') as f:
    content = f.read()

def unquote_src(match):
    # match.group(1) is the src path
    unquoted = urllib.parse.unquote(match.group(1))
    return f'src="{unquoted}"'

new_content = re.sub(r'src="(assets/[^"]+)"', unquote_src, content)

with open('index.php', 'w', encoding='utf-8') as f:
    f.write(new_content)
print("Done")

import pathlib
import re
path = pathlib.Path(r'C:\AppServ\www\tisbbp\admin\extensions\apreportforecast\apreportforecast_view2.php')
text = path.read_text(encoding='utf-8', errors='ignore')
pattern = re.compile(r"^(\s*)(?:include|include_once|require|require_once)\(\s*['\"](?:\./)?\.\.\/\.\.\/\.\.\/tcpdf/config/lang/eng\.php['\"]\s*\);", re.MULTILINE)
print(pattern.search(text) is not None)
for i, line in enumerate(text.splitlines(), 1):
    if "require_once('../../../tcpdf/config/lang/eng.php');" in line:
        print('LINE', i, repr(line))
        break

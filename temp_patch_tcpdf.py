import os
import re
root = r'C:\AppServ\www\tisbbp\admin\extensions'
pattern_config = re.compile(r"^(\s*)(?:include|include_once|require|require_once)\(\s*['\"](?:\./)?\.\.\/\.\.\/\.\.\/config\.php['\"]\s*\);", re.MULTILINE)
pattern_tcpdf_lang = re.compile(r"^(\s*)(?:include|include_once|require|require_once)\(\s*['\"](?:\./)?\.\.\/\.\.\/\.\.\/tcpdf/config/lang/eng\.php['\"]\s*\);", re.MULTILINE)
pattern_tcpdf = re.compile(r"^(\s*)(?:include|include_once|require|require_once)\(\s*['\"](?:\./)?\.\.\/\.\.\/\.\.\/tcpdf/tcpdf\.php['\"]\s*\);", re.MULTILINE)
pattern_logo = re.compile(r"^(\s*)(\$pdf->Image\s*\(\s*['\"](?:\./)?\.\.\/\.\.\/\.\.\/tcpdf/images/tcpdf_logo\.jpg['\"]\s*,.*\);)$", re.MULTILINE)
changed = []
for dirpath, dirnames, filenames in os.walk(root):
    for fn in filenames:
        if not fn.lower().endswith('.php'):
            continue
        path = os.path.join(dirpath, fn)
        with open(path, 'r', encoding='utf-8', errors='ignore') as f:
            text = f.read()
        new = text
        if pattern_config.search(new) or pattern_tcpdf_lang.search(new) or pattern_tcpdf.search(new) or pattern_logo.search(new):
            if "baseDir = realpath(__DIR__ . '/../../..');" not in new:
                m = re.search(r'<\?(php)?', new)
                if m:
                    insert_pos = m.end()
                    new = new[:insert_pos] + "\n$baseDir = realpath(__DIR__ . '/../../..');\nif ($baseDir === false) {\n    die('Unable to resolve base directory');\n}\n" + new[insert_pos:]
            new = pattern_config.sub(r"\1include $baseDir . '/config.php';", new)
            new = pattern_tcpdf_lang.sub(r"\1include $baseDir . '/tcpdf/config/lang/eng.php';", new)
            new = pattern_tcpdf.sub(r"\1include $baseDir . '/tcpdf/tcpdf.php';", new)
            new = pattern_logo.sub(r"\1$pdf->Image($baseDir . '/tcpdf/images/tcpdf_logo.jpg',5,5,30);", new)
            if new != text:
                with open(path, 'w', encoding='utf-8') as f:
                    f.write(new)
                changed.append(path)
print('CHANGED', len(changed))
for p in changed:
    print(p)

from pathlib import Path
import hashlib,json,zipfile,re
root=Path(__file__).resolve().parents[1]
d=json.loads((root/'download/manifest.json').read_text())
for item in d['packages']:
 p=root/'download'/item['file']
 assert p.stat().st_size==item['bytes']
 assert hashlib.sha256(p.read_bytes()).hexdigest()==item['sha256']
 with zipfile.ZipFile(p) as z:
  assert z.testzip() is None
  assert len(z.namelist())==len(set(z.namelist()))
  assert all(not n.startswith('/') and '..' not in n.split('/') for n in z.namelist())
  assert len(set(n.split('/')[0] for n in z.namelist()))==1
  if p.name.startswith('ar-wordpress'):
   assert 'ar-wordpress/ar-wordpress.php' in z.namelist()
   assert 'ar-wordpress/theme/ar-theme/style.css' in z.namelist()
   data=json.loads(z.read('ar-wordpress/site-data.json'))
   assert len(data['articles'])==10 and len(data['products'])==5
   assert len(set(x['slug'] for x in data['pages']))==len(data['pages'])
   assert len(set(x['sku'] for x in data['products']))==5
   assert set(data['menu']).issubset({x['slug'] for x in data['pages']})
   assert 'pochod-bohemia' not in data['menu']
   assert all(x['image'].startswith('https://adrenalinerace.eu/wp-content/uploads/') for x in data['articles'])
   assert all('AR-DEV-' in x['sku'] for x in data['products'])
  else:
   assert 'ar-theme/style.css' in z.namelist() and 'ar-theme/index.php' in z.namelist()
  for name in z.namelist():
   if name.endswith('.php'): assert b"ABSPATH" in z.read(name), name
print('OK: integrity, package layout, 10 articles, 5 unique test SKUs, menu and theme.')

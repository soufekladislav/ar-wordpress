from pathlib import Path
import zipfile,json,hashlib
ROOT=Path(__file__).resolve().parents[1]
OUT=ROOT/'download'
OUT.mkdir(exist_ok=True)
VERSION='0.1.0-beta.1'
def package(path, sources):
    with zipfile.ZipFile(path,'w',zipfile.ZIP_DEFLATED,compresslevel=9) as z:
        for directory,prefix in sources:
            for f in sorted(directory.rglob('*')):
                if f.is_file():
                    name=prefix+'/'+f.relative_to(directory).as_posix()
                    info=zipfile.ZipInfo(name,(2026,12,17,0,0,0))
                    info.compress_type=zipfile.ZIP_DEFLATED
                    info.external_attr=0o100644<<16
                    z.writestr(info,f.read_bytes())
theme=ROOT/'themes/ar-theme'
builder=ROOT/'plugins/ar-wordpress'
plugin_file=OUT/f'ar-wordpress-{VERSION}.zip'
theme_file=OUT/f'ar-theme-{VERSION}.zip'
package(theme_file,[(theme,'ar-theme')])
package(plugin_file,[(builder,'ar-wordpress'),(theme,'ar-wordpress/theme/ar-theme')])
manifest={'version':VERSION,'channel':'dev-beta','requires_wordpress':'6.4','requires_php':'7.4','upstream':'https://github.com/soufekladislav/fresh-wordpress','upstream_tree':'9f589053b841bc2f9736c600417b9438bd2fd956','packages':[]}
for f in [plugin_file,theme_file]:
    manifest['packages'].append({'file':f.name,'bytes':f.stat().st_size,'sha256':hashlib.sha256(f.read_bytes()).hexdigest()})
(OUT/'manifest.json').write_text(json.dumps(manifest,indent=2)+'\n')
print(json.dumps(manifest,indent=2))

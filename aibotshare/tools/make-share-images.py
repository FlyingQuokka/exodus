"""Builds the 1200 x 630 share images (the picture shown when a page link is posted on social media
or in chat apps) and saves them as PNG files in the theme, at btv-theme/assets/img/share.

Run: python tools/make-share-images.py
Needs Google Chrome. The HTML for each card is kept in Designs-WP/Share so a card can be checked or changed.
Copy rules: no percentages or dates that change (the Founders discount changes on December 12).
"""
import html
import pathlib
import subprocess

ROOT = pathlib.Path(__file__).resolve().parent.parent
ASSETS = ROOT / 'site' / 'btv-theme' / 'assets'
OUT = ASSETS / 'img' / 'share'
SRC = ROOT / 'Designs-WP' / 'Share'
CHROME = r'C:\Program Files\Google\Chrome\Application\chrome.exe'

CARDS = [
    ('btv-share-default', '', 'Build it. Share it. <em>Sell it.</em>',
     'AI bots from your own instructions and files, on the model you choose. No code.'),
    ('btv-share-getbotterverse', 'For custom GPT builders', 'Move your custom GPTs <em>to Botterverse</em>',
     'Paste in your instructions, upload your files and give your customers one new link.'),
    ('btv-share-founders', 'Founders offer', 'Join as a <em>Founder</em>',
     'Keep your Founders discount on every plan for life.'),
    ('btv-share-custom-gpt-retired', 'Help for custom GPT builders', 'Your custom GPT has stopped. <em>Here\'s what to do now.</em>',
     'A five-step checklist to rebuild your bot and tell your customers.'),
    ('btv-share-gemini-gems', 'Help for Gemini Gem builders', 'Your Gems become skills on <em>December 17</em>',
     'Some files don\'t carry over. Check each Gem first.'),
]

PAGE = """<!DOCTYPE html><html><head><meta charset="utf-8"><style>
@font-face {{ font-family: 'Baloo 2'; src: url('{fonts}/btv-baloo-2.woff2') format('woff2'); font-weight: 400 800; }}
@font-face {{ font-family: 'Nunito Sans'; src: url('{fonts}/btv-nunito-sans.woff2') format('woff2'); font-weight: 200 1000; }}
html, body {{ margin: 0; width: 1200px; height: 630px; overflow: hidden; }}
body {{ background: #282637; color: #fff; font-family: 'Nunito Sans', sans-serif; position: relative; }}
.ring {{ position: absolute; right: -170px; top: -170px; width: 560px; height: 560px; border-radius: 50%;
  border: 70px solid rgba(220,143,213,.16); }}
.ring2 {{ position: absolute; left: -120px; bottom: -220px; width: 420px; height: 420px; border-radius: 50%;
  border: 46px solid rgba(220,143,213,.10); }}
.wrap {{ position: absolute; left: 90px; right: 90px; top: 0; bottom: 0; display: flex; flex-direction: column; justify-content: center; }}
.logo {{ width: 330px; height: auto; position: absolute; left: 90px; top: 64px; }}
.eyebrow {{ display: inline-block; align-self: flex-start; background: rgba(220,143,213,.18); color: #dc8fd5; font-weight: 800;
  font-size: 26px; letter-spacing: .04em; text-transform: uppercase; padding: 8px 20px; border-radius: 999px; margin: 80px 0 20px; }}
h1 {{ font-family: 'Baloo 2', sans-serif; font-weight: 800; font-size: {size}px; line-height: 1.06; margin: {h1top} 0 24px; max-width: 1000px; }}
h1 em {{ font-style: normal; color: #dc8fd5; }}
p {{ font-size: 34px; line-height: 1.35; color: #d6d4e6; margin: 0; max-width: 820px; }}
.url {{ position: absolute; right: 90px; bottom: 56px; font-size: 26px; font-weight: 800; color: #b4b1cc; letter-spacing: .02em; }}
</style></head><body>
<div class="ring"></div><div class="ring2"></div>
<img class="logo" src="{logo}" alt="">
<div class="wrap">{eyebrow}<h1>{head}</h1><p>{sub}</p></div>
<div class="url">botterverse.com</div>
</body></html>"""


def main():
    OUT.mkdir(parents=True, exist_ok=True)
    SRC.mkdir(parents=True, exist_ok=True)
    fonts = (ASSETS / 'fonts').as_uri()
    logo = (ASSETS / 'img' / 'btv-logo-transparent-light.svg').as_uri()
    for name, eyebrow, head, sub in CARDS:
        plain = len(head.replace('<em>', '').replace('</em>', ''))
        size = 92 if plain < 32 else 74 if plain < 46 else 62
        page = PAGE.format(
            fonts=fonts, logo=logo, size=size,
            h1top='0' if eyebrow else '70px',
            eyebrow=f'<div class="eyebrow">{html.escape(eyebrow)}</div>' if eyebrow else '',
            head=head.replace("'", '&#8217;'), sub=html.escape(sub).replace('&#x27;', '&#8217;'))
        src = SRC / f'{name}.html'
        src.write_text(page, encoding='utf-8')
        png = OUT / f'{name}.png'
        subprocess.run([CHROME, '--headless=new', '--disable-gpu', '--hide-scrollbars', '--force-device-scale-factor=1',
                        '--window-size=1200,630', '--allow-file-access-from-files', f'--screenshot={png}', src.as_uri()],
                       check=True, capture_output=True)
        print(png.relative_to(ROOT), png.stat().st_size, 'bytes')


if __name__ == '__main__':
    main()

"""Build the calendar's fixed text masks. Only needed when changing the typography."""
from pathlib import Path
from PIL import Image, ImageFont, ImageDraw
import base64, zlib, json

labels = {}
def render(text, size, bold=True):
    face = "segoeuib.ttf" if bold else "seguisb.ttf"
    font = ImageFont.truetype("C:/Windows/Fonts/" + face, size)
    x,y,r,b = font.getbbox(text)
    im = Image.new("L", (r-x,b-y))
    ImageDraw.Draw(im).text((-x,-y), text, font=font, fill=255)
    im = im.crop(im.getbbox())
    labels[text] = [im.width, im.height, base64.b64encode(im.tobytes()).decode()]

for i in range(1,32): render(str(i), 41)
for day in "SU MO TU WE TH FR SA".split(): render(day, 23)
for month in "January February March April May June July August September October November December".split():
    render(month, 38)
for q in range(1,5): render("Q"+str(q), 25)
blob = base64.b64encode(zlib.compress(json.dumps(labels).encode(),9)).decode()
path = Path(__file__).parent / "streakbot/calendar.php"
src = path.read_text(encoding="utf8").split("// Generated labels")[0]
path.write_text(src+"// Generated labels from build-calendar.py\nconst CALENDAR_LABELS = '"+blob+"';\n",encoding="utf8")

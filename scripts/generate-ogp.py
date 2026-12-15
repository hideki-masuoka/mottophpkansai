#!/usr/bin/env python3
"""Generate 1200x630 OGP PNG images for mottophpkansai news announcements."""

from pathlib import Path
from typing import TypedDict

from PIL import Image, ImageDraw, ImageFont

WIDTH = 1200
HEIGHT = 630

# Color palette matching existing OGP images and mottophpkansai site
COLOR_BG = "#FFFFFF"
COLOR_PRIMARY = "#3B4279"
COLOR_ACCENT = "#7B6CF0"
COLOR_PANEL_BG = "#EEF0FB"
COLOR_HEADING = "#111827"
COLOR_BODY = "#374151"
COLOR_MUTED = "#6B7280"
COLOR_WHITE = "#FFFFFF"

FONT_DIR = Path.home() / ".local/share/fonts/n"
FONT_BOLD = str(FONT_DIR / "NotoSansJP_Bold.ttf")
FONT_MEDIUM = str(FONT_DIR / "NotoSansJP_Medium.ttf")
FONT_REGULAR = str(FONT_DIR / "NotoSansJP_Regular.ttf")

OUTPUT_DIR = Path(__file__).resolve().parent.parent / "public/images/ogp"


class EventMeta(TypedDict):
    kicker: str
    title: str
    title_size: int
    date_badge: str
    venue: str
    apply_url: str


EVENTS: dict[str, EventMeta] = {
    "zenyasai": {
        "kicker": "PHPカンファレンス関西2026",
        "title": "非公式闇前夜祭",
        "title_size": 84,
        "date_badge": "2027年1月15日（金）18:30〜21:00",
        "venue": "キャンパスプラザ京都 ホール（JR京都駅前）",
        "apply_url": "申込: phphiunkaku.connpass.com/event/414496/",
    },
    "after_hack": {
        "kicker": "PHPカンファレンス関西2026",
        "title": "非公式アフター御苑ハック",
        "title_size": 66,
        "date_badge": "2027年1月17日（日）10:00〜16:30",
        "venue": "鴨沂会館（鴨川・京都御苑エリア）",
        "apply_url": "申込: phphiunkaku.connpass.com/event/414499/",
    },
    "site_notice": {
        "kicker": "PHPカンファレンス関西2026",
        "title": "mottophpkansai",
        "title_size": 76,
        "date_badge": "2026年12月15日 お知らせ",
        "venue": "当サイトのお知らせ記事・関連告知に関するご案内",
        "apply_url": "mottophpkansai お知らせ",
    },
}


class OgpSpec(TypedDict):
    filename: str
    event: str
    heading: str
    lines: list[str]


SPECS: list[OgpSpec] = [
    {
        "filename": "2026-12-14-yami-zenyasai-lt-reminder.png",
        "event": "zenyasai",
        "heading": "LTエントリー受付中です",
        "lines": [
            "持ち時間1人5分、定員10名（先着順・参加無料）。",
            "資料に「象」か「歯ブラシ」の写真があればPHPに関する発表とみなされます。",
            "初めてのLTや実験的なネタも大歓迎です。",
            "※PHPカンファレンス関西2026実行委員会とは別組織の非公式イベントです。",
        ],
    },
    {
        "filename": "2026-12-15-after-gyoen-hack-announcement.png",
        "event": "after_hack",
        "heading": "本編翌日に開催します",
        "lines": [
            "PHPカンファレンス関西2026の翌日に開く臨時ハッカースペースです。",
            "電源・インターネット完備、飲食可、任意の時間で入退室できます。",
            "参加無料 ／ 定員20名 ／ 申込はconnpassで受付中。",
            "※PHPカンファレンス関西2026実行委員会とは別組織の非公式イベントです。",
        ],
    },
    {
        "filename": "2026-12-15-correction-and-apology.png",
        "event": "site_notice",
        "heading": "表記の訂正とお詫び（「本家」→「本編」）",
        "lines": [
            "お知らせ記事および関連告知において、PHPカンファレンス関西2026を",
            "誤って「本家」と表記していた箇所を「本編」に訂正いたしました。",
            "誤解を招く表現となりましたことを深くお詫び申し上げます。",
            "※PHPカンファレンス関西2026実行委員会とは別組織の非公式イベントです。",
        ],
    },
    {
        "filename": "2026-12-17-yami-zenyasai-teaser-talk.png",
        "event": "zenyasai",
        "heading": "本編登壇者向けティザートーク枠",
        "lines": [
            "翌日のPHPカンファレンス関西2026に登壇予定のみなさまへ。",
            "前夜祭のLT枠（5分）で本編トークの予告編や見どころを紹介しませんか？",
            "スライドの最終チェックやウォーミングアップにもおすすめです。",
            "※PHPカンファレンス関西2026実行委員会とは別組織の非公式イベントです。",
        ],
    },
    {
        "filename": "2026-12-21-yami-zenyasai-participation-status.png",
        "event": "zenyasai",
        "heading": "参加枠のご案内（定員55名・無料）",
        "lines": [
            "聞くだけの参加も大歓迎！カンファレンス本編に参加しない方もOKです。",
            "JR京都駅前のキャンパスプラザ京都 ホールで開催します。",
            "最新の申込状況・空き枠はconnpassイベントページをご確認ください。",
            "※PHPカンファレンス関西2026実行委員会とは別組織の非公式イベントです。",
        ],
    },
    {
        "filename": "2026-12-22-after-gyoen-hack-how-to-enjoy.png",
        "event": "after_hack",
        "heading": "試す・語る・散歩する",
        "lines": [
            "本編で気になった技術を試す、参加者と語り合う、鴨川や京都御苑を散歩する。",
            "過ごし方は自由！決まったタイムテーブルはありません。",
            "電源・Wi-Fiあり、入退室自由、参加無料（定員20名）。",
            "※PHPカンファレンス関西2026実行委員会とは別組織の非公式イベントです。",
        ],
    },
    {
        "filename": "2026-12-24-yami-zenyasai-lt-themes.png",
        "event": "zenyasai",
        "heading": "LTテーマの例・過去の雰囲気",
        "lines": [
            "PHPの最新機能、失敗談、運用ノウハウ、自作ツール、コミュニティの話など自由！",
            "和気あいあいとした雰囲気で、5分間気軽にアウトプットできます。",
            "資料に象か歯ブラシの写真があればPHP関連とみなされます。",
            "※PHPカンファレンス関西2026実行委員会とは別組織の非公式イベントです。",
        ],
    },
    {
        "filename": "2026-12-28-yami-zenyasai-year-end.png",
        "event": "zenyasai",
        "heading": "年末の声かけ",
        "lines": [
            "今年もあとわずか。年明け1月15日（金）は京都駅前でお会いしましょう！",
            "参加枠（無料）もLT枠もconnpassで引き続き受付中です。",
            "年内のうちに予定をカレンダーに入れておきませんか？",
            "※PHPカンファレンス関西2026実行委員会とは別組織の非公式イベントです。",
        ],
    },
    {
        "filename": "2026-12-29-after-gyoen-hack-year-end.png",
        "event": "after_hack",
        "heading": "移動・宿泊の計画ついでに",
        "lines": [
            "年末年始の帰省や遠征計画とあわせて、本編翌日の予定も押さえませんか？",
            "1月17日（日）10:00〜16:30、鴨川・京都御苑近くの鴨沂会館で開催。",
            "新幹線や飛行機の時間までふらっと立ち寄れるハッカースペースです。",
            "※PHPカンファレンス関西2026実行委員会とは別組織の非公式イベントです。",
        ],
    },
    {
        "filename": "2026-12-31-yami-zenyasai-year-end-lt.png",
        "event": "zenyasai",
        "heading": "年の瀬のLTエントリー声かけ",
        "lines": [
            "大晦日ですね。2027年最初のアウトプットを非公式闇前夜祭でしませんか？",
            "1人5分、定員10名（先着順・参加無料）。",
            "年末年始もconnpassからいつでもエントリーできます。",
            "※PHPカンファレンス関西2026実行委員会とは別組織の非公式イベントです。",
        ],
    },
    {
        "filename": "2027-01-04-yami-zenyasai-new-year.png",
        "event": "zenyasai",
        "heading": "新年あけましておめでとうございます",
        "lines": [
            "いよいよ来週1月15日（金）18:30より、非公式闇前夜祭を開催します！",
            "JR京都駅前 キャンパスプラザ京都 ホールにて、参加無料でお待ちしています。",
            "カンファレンス本編参加者もそうでない方も、connpassからお申し込みください。",
            "※PHPカンファレンス関西2026実行委員会とは別組織の非公式イベントです。",
        ],
    },
    {
        "filename": "2027-01-05-after-gyoen-hack-venue-guide.png",
        "event": "after_hack",
        "heading": "会場案内・帰り道の計画",
        "lines": [
            "会場は京阪「神宮丸太町駅」・地下鉄「丸太町駅」から徒歩圏の鴨沂会館です。",
            "河原町・京都駅方面へのアクセスも良く、夕方の帰路にも便利です。",
            "10:00〜16:30の間、好きな時間に入退室できます（参加無料・定員20名）。",
            "※PHPカンファレンス関西2026実行委員会とは別組織の非公式イベントです。",
        ],
    },
    {
        "filename": "2027-01-06-yami-zenyasai-tentative-timetable.png",
        "event": "zenyasai",
        "heading": "タイムテーブルのご案内",
        "lines": [
            "18:30 開場・受付 ／ 19:00 開会・LTスタート（1人5分）／ 21:00 閉会予定。",
            "最新タイムテーブル・登壇順はconnpassイベントページで随時更新します。",
            "参加枠・LT枠ともにconnpassにて受付中です。",
            "※PHPカンファレンス関西2026実行委員会とは別組織の非公式イベントです。",
        ],
    },
    {
        "filename": "2027-01-08-yami-zenyasai-remaining-seats.png",
        "event": "zenyasai",
        "heading": "開催まであと1週間・申込受付中",
        "lines": [
            "非公式闇前夜祭の開催まであと1週間となりました！",
            "参加枠（定員55名・無料）・LT枠（定員10名・先着）の最新残数は",
            "connpassイベントページをご確認のうえ、お早めにお申し込みください。",
            "※PHPカンファレンス関西2026実行委員会とは別組織の非公式イベントです。",
        ],
    },
    {
        "filename": "2027-01-09-yami-zenyasai-access-guide.png",
        "event": "zenyasai",
        "heading": "開催まであと6日・アクセス案内",
        "lines": [
            "会場のキャンパスプラザ京都はJR京都駅（中央口）から徒歩約5分です。",
            "18:30開場・受付開始。お仕事帰りや移動後にも立ち寄りやすい立地です。",
            "最新の参加案内はconnpassイベントページをご確認ください。",
            "※PHPカンファレンス関西2026実行委員会とは別組織の非公式イベントです。",
        ],
    },
    {
        "filename": "2027-01-11-yami-zenyasai-lt-lineup.png",
        "event": "zenyasai",
        "heading": "LT登壇者ラインナップ",
        "lines": [
            "バラエティ豊かなLTが集まっています！",
            "最新の登壇者・発表テーマはconnpassイベントページに掲載しています。",
            "聞くだけの参加も大歓迎ですので、ぜひお気軽にご参加ください。",
            "※PHPカンファレンス関西2026実行委員会とは別組織の非公式イベントです。",
        ],
    },
    {
        "filename": "2027-01-12-yami-zenyasai-lt-deadline.png",
        "event": "zenyasai",
        "heading": "LTエントリー受付・登壇準備のご案内",
        "lines": [
            "LTエントリーをご検討中の方は、お早めにconnpassよりご登録ください。",
            "持ち時間は1人5分。スライドに象か歯ブラシの写真をお忘れなく！",
            "接続端子や投影方法の詳細はconnpassの案内をご確認ください。",
            "※PHPカンファレンス関西2026実行委員会とは別組織の非公式イベントです。",
        ],
    },
    {
        "filename": "2027-01-13-yami-zenyasai-final-timetable.png",
        "event": "zenyasai",
        "heading": "タイムテーブル確定版のご案内",
        "lines": [
            "1月15日（金）18:30開場 ／ 19:00開会 ／ 21:00閉会予定です。",
            "最終の登壇順・タイムテーブルはconnpassイベントページをご確認ください。",
            "参加予定のみなさま、当日お会いできるのを楽しみにしています！",
            "※PHPカンファレンス関西2026実行委員会とは別組織の非公式イベントです。",
        ],
    },
    {
        "filename": "2027-01-14-yami-zenyasai-eve-notice.png",
        "event": "zenyasai",
        "heading": "いよいよ明日開催！前日案内",
        "lines": [
            "明日1月15日（金）18:30〜 キャンパスプラザ京都 ホールで開催します。",
            "JR京都駅から徒歩約5分。connpassの受付番号をご用意ください。",
            "キャンセルが出る場合もありますので、空き枠確認もconnpassからどうぞ。",
            "※PHPカンファレンス関西2026実行委員会とは別組織の非公式イベントです。",
        ],
    },
    {
        "filename": "2027-01-15-yami-zenyasai-day-notice.png",
        "event": "zenyasai",
        "heading": "本日開催！当日案内",
        "lines": [
            "本日18:30開場・19:00スタートです！",
            "会場：キャンパスプラザ京都 ホール（JR京都駅前 徒歩約5分）。",
            "防寒対策のうえ、お気をつけてお越しください。",
            "※PHPカンファレンス関西2026実行委員会とは別組織の非公式イベントです。",
        ],
    },
    {
        "filename": "2027-01-15-yami-zenyasai-doors-open.png",
        "event": "zenyasai",
        "heading": "まもなく開場します（18:30〜）",
        "lines": [
            "18:30よりキャンパスプラザ京都 ホールにて開場・受付を開始します。",
            "19:00開会予定です。ハッシュタグ #mottophpkansai で盛り上がりましょう！",
            "どうぞお気をつけてご来場ください。",
            "※PHPカンファレンス関西2026実行委員会とは別組織の非公式イベントです。",
        ],
    },
    {
        "filename": "2027-01-16-after-gyoen-hack-eve-reminder.png",
        "event": "after_hack",
        "heading": "本編お疲れさまでした！明日開催です",
        "lines": [
            "PHPカンファレンス関西2026お疲れさまでした！",
            "明日1月17日（日）10:00〜16:30、鴨沂会館でアフター御苑ハックを開催します。",
            "電源・Wi-Fiあり、入退室自由、参加無料。感想戦やコード書きにぜひどうぞ。",
            "※PHPカンファレンス関西2026実行委員会とは別組織の非公式イベントです。",
        ],
    },
    {
        "filename": "2027-01-17-after-gyoen-hack-doors-open.png",
        "event": "after_hack",
        "heading": "本日10:00 開場します！",
        "lines": [
            "本日10:00〜16:30、鴨沂会館（鴨川・京都御苑エリア）にて開場します。",
            "電源・インターネット完備、飲食可、任意の時間で入退室できます。",
            "参加無料です。お気をつけてお越しください！",
            "※PHPカンファレンス関西2026実行委員会とは別組織の非公式イベントです。",
        ],
    },
]


def draw_justified_text(
    draw: ImageDraw.ImageDraw,
    text: str,
    x: int,
    y: int,
    target_width: int,
    font: ImageFont.FreeTypeFont,
    fill: str,
) -> None:
    if len(text) <= 1:
        draw.text((x, y), text, font=font, fill=fill)
        return

    char_widths = [draw.textlength(ch, font=font) for ch in text]
    total_char_width = sum(char_widths)
    spacing = (target_width - total_char_width) / (len(text) - 1)
    cursor_x = float(x)
    for ch, w in zip(text, char_widths):
        draw.text((cursor_x, y), ch, font=font, fill=fill)
        cursor_x += w + spacing


def generate_image(spec: OgpSpec) -> Path:
    event = EVENTS[spec["event"]]
    img = Image.new("RGB", (WIDTH, HEIGHT), COLOR_BG)
    draw = ImageDraw.Draw(img)

    # Top accent bar
    draw.rectangle([0, 0, WIDTH, 10], fill=COLOR_PRIMARY)

    margin_x = 64
    font_kicker = ImageFont.truetype(FONT_BOLD, 34)
    font_title = ImageFont.truetype(FONT_BOLD, event["title_size"])
    font_badge = ImageFont.truetype(FONT_BOLD, 38)
    font_venue = ImageFont.truetype(FONT_BOLD, 30)
    font_heading = ImageFont.truetype(FONT_BOLD, 36)
    font_body = ImageFont.truetype(FONT_REGULAR, 24)
    font_footer = ImageFont.truetype(FONT_REGULAR, 24)
    font_pill = ImageFont.truetype(FONT_BOLD, 28)

    # 1. Kicker justified to title width
    title_width = int(draw.textlength(event["title"], font=font_title))
    draw_justified_text(draw, event["kicker"], margin_x, 30, title_width, font_kicker, COLOR_ACCENT)

    # 2. Event title
    title_y = 76 if event["title_size"] >= 80 else 84
    draw.text((margin_x, title_y), event["title"], font=font_title, fill=COLOR_PRIMARY)

    # 3. Date badge
    badge_y = 192
    badge_pad_x = 26
    badge_pad_y = 10
    badge_text_w = draw.textlength(event["date_badge"], font=font_badge)
    badge_w = int(badge_text_w + badge_pad_x * 2)
    badge_h = 64
    draw.rounded_rectangle(
        [margin_x, badge_y, margin_x + badge_w, badge_y + badge_h],
        radius=20,
        fill=COLOR_PRIMARY,
    )
    draw.text((margin_x + badge_pad_x, badge_y + badge_pad_y), event["date_badge"], font=font_badge, fill=COLOR_WHITE)

    # 4. Venue
    draw.text((margin_x, 274), event["venue"], font=font_venue, fill=COLOR_BODY)

    # 5. Announcement heading + accent underline
    heading_y = 324
    draw.text((margin_x, heading_y), spec["heading"], font=font_heading, fill=COLOR_HEADING)
    heading_w = int(draw.textlength(spec["heading"], font=font_heading))
    draw.rectangle([margin_x, heading_y + 50, margin_x + heading_w, heading_y + 55], fill=COLOR_ACCENT)

    # 6. Body panel
    panel_y0 = 392
    panel_y1 = 550
    draw.rounded_rectangle(
        [margin_x, panel_y0, WIDTH - margin_x, panel_y1],
        radius=16,
        fill=COLOR_PANEL_BG,
    )
    line_y = panel_y0 + 16
    for line in spec["lines"]:
        draw.text((margin_x + 24, line_y), line, font=font_body, fill=COLOR_BODY)
        line_y += 33

    # 7. Footer: URL left, #mottophpkansai pill right
    draw.text((margin_x, 574), event["apply_url"], font=font_footer, fill=COLOR_MUTED)

    pill_text = "#mottophpkansai"
    pill_pad_x = 22
    pill_w = int(draw.textlength(pill_text, font=font_pill) + pill_pad_x * 2)
    pill_x0 = WIDTH - margin_x - pill_w
    pill_y0 = 564
    pill_y1 = 612
    draw.rounded_rectangle([pill_x0, pill_y0, WIDTH - margin_x, pill_y1], radius=24, fill=COLOR_PRIMARY)
    draw.text((pill_x0 + pill_pad_x, pill_y0 + 6), pill_text, font=font_pill, fill=COLOR_WHITE)

    OUTPUT_DIR.mkdir(parents=True, exist_ok=True)
    out_path = OUTPUT_DIR / spec["filename"]
    img.save(out_path, format="PNG")
    return out_path


def main() -> None:
    for spec in SPECS:
        out = generate_image(spec)
        print(f"Generated: {out.name}")


if __name__ == "__main__":
    main()

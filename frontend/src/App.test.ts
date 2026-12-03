import { fireEvent, render, screen } from '@testing-library/svelte';
import { describe, expect, it } from 'vitest';
import App from './App.svelte';
import type { HomePagePayload } from './types';

const fixture: HomePagePayload = {
  site: {
    name: 'mottophpkansai',
    tagline: 'PHPカンファレンス関西を、もっと楽しく、もっと深く。',
    description:
      'PHPカンファレンス関西の来場者体験をさらに良くするための非公式コミュニティイベントです。',
    contactFormUrl: 'https://forms.gle/PLACEHOLDER-CONTACT-FORM',
    hashtag: '#mottophpkansai',
    relatedHashtags: ['#phpkansai'],
    socialLinks: [
      { label: 'X (#mottophpkansai)', url: 'https://x.com/search?q=%23mottophpkansai' },
    ],
    techStack: [
      { name: 'PHP 8.6', url: 'https://www.php.net/' },
      { name: 'Flight PHP', url: 'https://docs.flightphp.com/' },
    ],
    disclaimer: '本サイトで紹介しているイベントは有志による非公式コミュニティイベントです。',
    officialConference: {
      title: 'PHPカンファレンス関西2026',
      date: '2027年1月16日(土)',
      venue: '京都リサーチパーク 4号館',
      summary:
        '2026年のPHPカンファレンス関西は、2027年1月16日(土)に京都リサーチパークで開催される本編カンファレンスです。',
      url: 'https://2026.kphpug.jp/',
    },
    photoGallery: {
      albumUrl: 'https://photos.app.goo.gl/63Sg6zENjd1Yj4eN8',
      driveFolderId: null,
    },
  },
  upcomingEvents: [
    {
      id: '414496',
      title: '非公式闇前夜祭->PHPカンファレンス関西2026',
      status: 'upcoming',
      date: '2027-01-15',
      displayDate: '2027年1月15日(金) 18:30〜',
      venue: 'キャンパスプラザ京都',
      area: '京都',
      summary: '前夜祭',
      url: 'https://phphiunkaku.connpass.com/event/414496/',
      tags: ['前夜祭', '京都'],
    },
    {
      id: '414499',
      title: '非公式アフター御苑ハック->PHPカンファレンス関西2026',
      status: 'upcoming',
      date: '2027-01-17',
      displayDate: '2027年1月17日(日) 10:00〜',
      venue: '鴨沂会館',
      area: '京都',
      summary: 'アフターハック',
      url: 'https://phphiunkaku.connpass.com/event/414499/',
      tags: ['ハック', '京都'],
    },
  ],
  pastEvents: [
    {
      id: '360306',
      title: '【祝日】PHPer酒巡り2025 vol1 神戸・灘の日本酒',
      status: 'past',
      date: '2025-07-21',
      displayDate: '2025年7月21日(月・祝) 09:45〜',
      venue: '兵庫県神戸市・灘エリア',
      area: '神戸',
      summary: '酒巡り',
      url: 'https://connpass.com/event/360306/',
      tags: ['交流', '神戸'],
    },
    {
      id: '309163',
      title: '【非公式！前夜祭】 PHPカンファレンス関西2024',
      status: 'past',
      date: '2024-02-10',
      displayDate: '2024年2月10日(土) 18:00〜',
      venue: '大阪産業創造館',
      area: '大阪',
      summary: '2024前夜祭',
      url: 'https://connpass.com/event/309163/',
      tags: ['前夜祭', '大阪'],
    },
  ],
};

describe('App', () => {
  it('renders upcoming events, past events, and contact form link', () => {
    render(App, { data: fixture });

    expect(screen.getByRole('heading', { level: 1 })).toHaveTextContent('mottophpkansai');
    expect(screen.getByText('非公式闇前夜祭->PHPカンファレンス関西2026')).toBeInTheDocument();
    expect(
      screen.getByText('非公式アフター御苑ハック->PHPカンファレンス関西2026'),
    ).toBeInTheDocument();
    expect(screen.getByText('【祝日】PHPer酒巡り2025 vol1 神戸・灘の日本酒')).toBeInTheDocument();
    expect(screen.getByText('【非公式！前夜祭】 PHPカンファレンス関西2024')).toBeInTheDocument();

    const contactLink = screen.getByRole('link', { name: /Googleフォームで問い合わせる/ });
    expect(contactLink).toHaveAttribute('href', fixture.site.contactFormUrl);

    expect(screen.getByText('PHPカンファレンス関西2026（本編）について')).toBeInTheDocument();
    expect(screen.getByText('2027年1月16日(土)')).toBeInTheDocument();
    expect(screen.getByText('京都リサーチパーク 4号館')).toBeInTheDocument();

    const officialLink = screen.getByRole('link', { name: /公式サイトを見る/ });
    expect(officialLink).toHaveAttribute('href', 'https://2026.kphpug.jp/');
    expect(officialLink).toHaveAttribute('target', '_blank');
    expect(officialLink).toHaveAttribute('rel', expect.stringContaining('noopener'));

    const albumLink = screen.getByRole('link', { name: /Google フォトで写真を見る/ });
    expect(albumLink).toHaveAttribute('href', 'https://photos.app.goo.gl/63Sg6zENjd1Yj4eN8');
  });

  it('filters past events by area', async () => {
    render(App, { data: fixture });

    const kobeButton = screen.getByRole('button', { name: /神戸/ });
    await fireEvent.click(kobeButton);

    expect(screen.getByText('【祝日】PHPer酒巡り2025 vol1 神戸・灘の日本酒')).toBeInTheDocument();
    expect(
      screen.queryByText('【非公式！前夜祭】 PHPカンファレンス関西2024'),
    ).not.toBeInTheDocument();

    const allButton = screen.getByRole('button', { name: /すべて/ });
    await fireEvent.click(allButton);

    expect(screen.getByText('【非公式！前夜祭】 PHPカンファレンス関西2024')).toBeInTheDocument();
  });
});

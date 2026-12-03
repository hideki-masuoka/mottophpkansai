import { render, screen } from '@testing-library/svelte';
import { describe, expect, it } from 'vitest';
import EventCard from './EventCard.svelte';
import type { EventItem } from '../types';

const sampleEvent: EventItem = {
  id: '414496',
  title: '非公式闇前夜祭->PHPカンファレンス関西2026',
  status: 'upcoming',
  date: '2027-01-15',
  displayDate: '2027年1月15日(金) 18:30〜',
  venue: 'キャンパスプラザ京都（JR京都駅前）',
  area: '京都',
  summary: '非公式前夜祭です。',
  url: 'https://phphiunkaku.connpass.com/event/414496/',
  tags: ['前夜祭', '京都'],
};

describe('EventCard', () => {
  it('renders upcoming event details and connpass external link', () => {
    render(EventCard, { event: sampleEvent });

    expect(screen.getByText('募集中')).toBeInTheDocument();
    expect(screen.getByText(sampleEvent.title)).toBeInTheDocument();
    expect(screen.getByText(sampleEvent.displayDate)).toBeInTheDocument();
    expect(screen.getByText(sampleEvent.venue)).toBeInTheDocument();

    const link = screen.getByRole('link', { name: /connpassで参加登録/ });
    expect(link).toHaveAttribute('href', sampleEvent.url);
    expect(link).toHaveAttribute('target', '_blank');
    expect(link).toHaveAttribute('rel', expect.stringContaining('noopener'));
  });

  it('renders past event badge and archive link label', () => {
    render(EventCard, {
      event: {
        ...sampleEvent,
        status: 'past',
      },
    });

    expect(screen.getByText('開催終了')).toBeInTheDocument();
    expect(screen.getByRole('link', { name: /connpassで詳細を見る/ })).toBeInTheDocument();
    expect(screen.queryByText('スポンサー')).not.toBeInTheDocument();
    expect(screen.queryByText('開催支援者')).not.toBeInTheDocument();
  });

  it('renders sponsors and supporters with links and initial fallback', () => {
    render(EventCard, {
      event: {
        ...sampleEvent,
        sponsors: [
          {
            name: 'Kansai PHP Corp',
            url: 'https://sponsor.example.com/',
            iconUrl: '/images/sponsors/kansai.png',
          },
        ],
        supporters: [
          {
            name: 'Alice',
            url: 'https://x.com/alice',
            iconUrl: null,
          },
          {
            name: 'Bob',
            url: null,
            iconUrl: null,
          },
        ],
      },
    });

    expect(screen.getByText('スポンサー')).toBeInTheDocument();
    expect(screen.getByText('開催支援者')).toBeInTheDocument();

    const sponsorLink = screen.getByRole('link', { name: 'Kansai PHP Corp' });
    expect(sponsorLink).toHaveAttribute('href', 'https://sponsor.example.com/');
    expect(sponsorLink).toHaveAttribute('target', '_blank');
    expect(sponsorLink).toHaveAttribute('rel', expect.stringContaining('noopener'));
    expect(screen.getByAltText('Kansai PHP Corp')).toHaveAttribute(
      'src',
      '/images/sponsors/kansai.png',
    );

    const supporterLink = screen.getByRole('link', { name: 'Alice' });
    expect(supporterLink).toHaveAttribute('href', 'https://x.com/alice');
    expect(supporterLink).toHaveTextContent('A');

    expect(screen.queryByRole('link', { name: 'Bob' })).not.toBeInTheDocument();
    expect(screen.getByLabelText('Bob')).toHaveTextContent('B');
  });
});

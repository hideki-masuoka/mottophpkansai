import { render, screen } from '@testing-library/svelte';
import { describe, expect, it } from 'vitest';
import NewsSection from './NewsSection.svelte';
import type { NewsItem } from '../types';

describe('NewsSection', () => {
  const sampleItems: NewsItem[] = [
    {
      slug: '2026-12-07-announcement',
      title: '非公式闇前夜祭を開催します',
      publishedAt: '2026-12-07',
      category: '開催告知',
      status: 'published',
      summary: '概要',
      body: '本文',
      ogpImage: '/images/ogp/2026-12-07-announcement.png',
    },
  ];

  it('renders news items with links to detail and list pages', () => {
    render(NewsSection, { props: { items: sampleItems } });

    const detailLink = screen.getByRole('link', { name: /非公式闇前夜祭を開催します/ });
    expect(detailLink).toHaveAttribute('href', '/news/2026-12-07-announcement');

    const listLink = screen.getByRole('link', { name: /お知らせ一覧を見る/ });
    expect(listLink).toHaveAttribute('href', '/news');
  });

  it('renders nothing when items is empty', () => {
    const { container } = render(NewsSection, { props: { items: [] } });
    expect(container.querySelector('section')).toBeNull();
  });
});

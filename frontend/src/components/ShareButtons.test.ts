import { fireEvent, render, screen } from '@testing-library/svelte';
import { describe, expect, it, vi } from 'vitest';
import ShareButtons from './ShareButtons.svelte';

describe('ShareButtons', () => {
  it('renders X, Bluesky, Facebook, and Hatena share links with encoded params', () => {
    render(ShareButtons, {
      props: {
        title: '非公式闇前夜祭',
        url: 'https://phphiunkaku.connpass.com/event/414496/',
        hashtag: '#mottophpkansai',
      },
    });

    const xLink = screen.getByRole('link', { name: 'X でポスト' });
    expect(xLink).toHaveAttribute(
      'href',
      'https://twitter.com/intent/tweet?text=%E9%9D%9E%E5%85%AC%E5%BC%8F%E9%97%87%E5%89%8D%E5%A4%9C%E7%A5%AD%20%23mottophpkansai&url=https%3A%2F%2Fphphiunkaku.connpass.com%2Fevent%2F414496%2F',
    );
    expect(xLink).toHaveAttribute('target', '_blank');
    expect(xLink).toHaveAttribute('rel', expect.stringContaining('noopener'));

    const bskyLink = screen.getByRole('link', { name: 'Bluesky' });
    expect(bskyLink).toHaveAttribute(
      'href',
      expect.stringContaining('https://bsky.app/intent/compose?text='),
    );

    const fbLink = screen.getByRole('link', { name: 'Facebook' });
    expect(fbLink).toHaveAttribute(
      'href',
      'https://www.facebook.com/sharer/sharer.php?u=https%3A%2F%2Fphphiunkaku.connpass.com%2Fevent%2F414496%2F',
    );

    const hatenaLink = screen.getByRole('link', { name: 'はてブ' });
    expect(hatenaLink).toHaveAttribute(
      'href',
      'https://b.hatena.ne.jp/entry/panel/?url=https%3A%2F%2Fphphiunkaku.connpass.com%2Fevent%2F414496%2F&btitle=%E9%9D%9E%E5%85%AC%E5%BC%8F%E9%97%87%E5%89%8D%E5%A4%9C%E7%A5%AD',
    );
  });

  it('copies url to clipboard and updates button label', async () => {
    const writeText = vi.fn().mockResolvedValue(undefined);
    Object.assign(navigator, { clipboard: { writeText } });

    render(ShareButtons, {
      props: {
        title: '非公式闇前夜祭',
        url: 'https://phphiunkaku.connpass.com/event/414496/',
      },
    });

    const copyBtn = screen.getByRole('button', { name: 'リンクをコピー' });
    await fireEvent.click(copyBtn);

    expect(writeText).toHaveBeenCalledWith('https://phphiunkaku.connpass.com/event/414496/');
    expect(screen.getByRole('button', { name: 'コピーしました' })).toBeInTheDocument();
  });

  it('uses Web Share API when available, otherwise falls back to clipboard copy', async () => {
    const share = vi.fn().mockResolvedValue(undefined);
    const writeText = vi.fn().mockResolvedValue(undefined);
    Object.assign(navigator, { share, clipboard: { writeText } });

    render(ShareButtons, {
      props: {
        title: '非公式闇前夜祭',
        url: 'https://phphiunkaku.connpass.com/event/414496/',
        hashtag: '#mottophpkansai',
      },
    });

    const shareBtn = screen.getByRole('button', { name: '共有' });
    await fireEvent.click(shareBtn);

    expect(share).toHaveBeenCalledWith({
      title: '非公式闇前夜祭',
      text: '非公式闇前夜祭 #mottophpkansai',
      url: 'https://phphiunkaku.connpass.com/event/414496/',
    });
    expect(writeText).not.toHaveBeenCalled();

    // Fallback when navigator.share is unavailable
    Object.assign(navigator, { share: undefined });
    await fireEvent.click(shareBtn);
    expect(writeText).toHaveBeenCalledWith('https://phphiunkaku.connpass.com/event/414496/');
  });
});

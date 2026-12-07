import { fireEvent, render, screen } from '@testing-library/svelte';
import { describe, expect, it, vi } from 'vitest';
import ShareButtons from './ShareButtons.svelte';

describe('ShareButtons', () => {
  it('renders X post link with encoded text and url', () => {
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
});

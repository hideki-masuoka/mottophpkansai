import { fireEvent, render, screen } from '@testing-library/svelte';
import { describe, expect, it } from 'vitest';
import PhotoGallerySection from './PhotoGallerySection.svelte';
import type { GalleryPhoto, PhotoGalleryConfig } from '../types';

const galleryConfig: PhotoGalleryConfig = {
  albumUrl: 'https://photos.app.goo.gl/63Sg6zENjd1Yj4eN8',
  driveFolderId: null,
};

const samplePhotos: GalleryPhoto[] = [
  {
    id: 'img_1',
    name: 'venue-1.jpg',
    mimeType: 'image/jpeg',
    imageUrl: '/api/gallery/image/img_1',
  },
  {
    id: 'img_2',
    name: 'venue-2.jpg',
    mimeType: 'image/jpeg',
    imageUrl: '/api/gallery/image/img_2',
  },
];

describe('PhotoGallerySection', () => {
  it('renders fallback album link when photos are empty', () => {
    render(PhotoGallerySection, { galleryConfig, photos: [] });

    expect(screen.getByText('過去の開催フォトアルバム')).toBeInTheDocument();
    const link = screen.getByRole('link', { name: /Google フォトで写真を見る/ });
    expect(link).toHaveAttribute('href', galleryConfig.albumUrl);
    expect(link).toHaveAttribute('target', '_blank');
    expect(link).toHaveAttribute('rel', expect.stringContaining('noopener'));
  });

  it('renders photo grid and opens lightbox on click', async () => {
    render(PhotoGallerySection, { galleryConfig, photos: samplePhotos });

    const firstButton = screen.getByRole('button', { name: '写真を拡大表示: venue-1.jpg' });
    await fireEvent.click(firstButton);

    const dialog = screen.getByRole('dialog', { name: 'venue-1.jpg' });
    expect(dialog).toBeInTheDocument();
    expect(screen.getByText('1 / 2')).toBeInTheDocument();

    await fireEvent.click(screen.getByRole('button', { name: '次の写真' }));
    expect(screen.getByRole('dialog', { name: 'venue-2.jpg' })).toBeInTheDocument();
    expect(screen.getByText('2 / 2')).toBeInTheDocument();

    await fireEvent.click(screen.getByRole('button', { name: '閉じる' }));
    expect(screen.queryByRole('dialog')).not.toBeInTheDocument();
  });
});

import { render, screen } from '@testing-library/svelte';
import { describe, expect, it } from 'vitest';
import Footer from './Footer.svelte';
import type { TechStackItem } from '../types';

const sampleTechStack: TechStackItem[] = [
  { name: 'PHP 8.6', url: 'https://www.php.net/' },
  { name: 'Flight PHP', url: 'https://docs.flightphp.com/' },
  { name: 'FrankenPHP', url: 'https://frankenphp.dev/' },
  { name: 'Svelte 5', url: 'https://svelte.dev/' },
  { name: 'Cloud Run', url: 'https://cloud.google.com/run' },
];

describe('Footer', () => {
  it('renders tech stack chips with external links', () => {
    render(Footer, { siteName: 'mottophpkansai', techStack: sampleTechStack });

    expect(screen.getByText('Built with')).toBeInTheDocument();

    for (const item of sampleTechStack) {
      const link = screen.getByRole('link', { name: item.name });
      expect(link).toHaveAttribute('href', item.url);
      expect(link).toHaveAttribute('target', '_blank');
      expect(link).toHaveAttribute('rel', expect.stringContaining('noopener'));
    }
  });
});

import { describe, expect, it, beforeEach } from 'vitest';
import { readInitialData } from './initialData';

describe('readInitialData', () => {
  beforeEach(() => {
    document.body.innerHTML = '';
  });

  it('parses valid initial-data script tag', () => {
    const payload = {
      site: {
        name: 'mottophpkansai',
        tagline: 'Tagline',
        description: 'Description',
        contactFormUrl: 'https://forms.gle/example',
        hashtag: '#mottophpkansai',
        relatedHashtags: ['#phpkansai'],
        socialLinks: [{ label: 'X', url: 'https://x.com/' }],
        techStack: [{ name: 'PHP 8.6', url: 'https://www.php.net/' }],
        disclaimer: 'Disclaimer',
      },
      upcomingEvents: [],
      pastEvents: [],
    };

    const script = document.createElement('script');
    script.id = 'initial-data';
    script.type = 'application/json';
    script.textContent = JSON.stringify(payload);
    document.body.appendChild(script);

    expect(readInitialData(document)).toEqual(payload);
  });

  it('throws when initial-data script tag is missing', () => {
    expect(() => readInitialData(document)).toThrow(/initial-data/);
  });
});

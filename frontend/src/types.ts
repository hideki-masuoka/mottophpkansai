export type EventStatus = 'upcoming' | 'past';

export interface EventItem {
  id: string;
  title: string;
  status: EventStatus;
  date: string;
  displayDate: string;
  venue: string;
  area: string;
  summary: string;
  url: string;
  tags: string[];
}

export interface SocialLink {
  label: string;
  url: string;
}

export interface TechStackItem {
  name: string;
  url: string;
}

export interface SiteConfig {
  name: string;
  tagline: string;
  description: string;
  contactFormUrl: string;
  hashtag: string;
  relatedHashtags: string[];
  socialLinks: SocialLink[];
  techStack: TechStackItem[];
  disclaimer: string;
}

export interface HomePagePayload {
  site: SiteConfig;
  upcomingEvents: EventItem[];
  pastEvents: EventItem[];
}

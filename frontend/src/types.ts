export type EventStatus = 'upcoming' | 'past';

export interface EventContributor {
  name: string;
  url?: string | null;
  iconUrl?: string | null;
}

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
  sponsors?: EventContributor[];
  supporters?: EventContributor[];
}

export interface SocialLink {
  label: string;
  url: string;
}

export interface TechStackItem {
  name: string;
  url: string;
}

export interface OfficialConference {
  title: string;
  date: string;
  venue: string;
  summary: string;
  url: string;
}

export interface PhotoGalleryConfig {
  albumUrl: string;
  driveFolderId?: string | null;
}

export interface GalleryPhoto {
  id: string;
  name: string;
  mimeType: string;
  imageUrl: string;
}

export interface NewsItem {
  slug: string;
  title: string;
  publishedAt: string;
  category: string;
  status: 'published' | 'draft';
  summary: string;
  body: string;
  ogpImage: string;
  relatedEventId?: string | null;
  hashtag?: string | null;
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
  officialConference?: OfficialConference | null;
  photoGallery?: PhotoGalleryConfig | null;
}

export interface HomePagePayload {
  site: SiteConfig;
  upcomingEvents: EventItem[];
  pastEvents: EventItem[];
  galleryPhotos?: GalleryPhoto[];
  latestNews?: NewsItem[];
}

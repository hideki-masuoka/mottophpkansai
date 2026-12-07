<script lang="ts">
  import type { HomePagePayload } from './types';
  import Header from './components/Header.svelte';
  import Hero from './components/Hero.svelte';
  import NewsSection from './components/NewsSection.svelte';
  import EventSection from './components/EventSection.svelte';
  import PhotoGallerySection from './components/PhotoGallerySection.svelte';
  import AboutSection from './components/AboutSection.svelte';
  import ContactSection from './components/ContactSection.svelte';
  import Footer from './components/Footer.svelte';

  interface Props {
    data: HomePagePayload;
  }

  let { data }: Props = $props();
</script>

<div class="page">
  <Header siteName={data.site.name} upcomingCount={data.upcomingEvents.length} />

  <main>
    <Hero
      site={data.site}
      upcomingCount={data.upcomingEvents.length}
      pastCount={data.pastEvents.length}
    />
    <NewsSection items={data.latestNews ?? []} />
    <EventSection
      upcomingEvents={data.upcomingEvents}
      pastEvents={data.pastEvents}
      officialConference={data.site.officialConference}
      hashtag={data.site.hashtag}
    />
    <PhotoGallerySection galleryConfig={data.site.photoGallery} photos={data.galleryPhotos ?? []} />
    <AboutSection />
    <ContactSection site={data.site} />
  </main>

  <Footer siteName={data.site.name} techStack={data.site.techStack} />
</div>

<style>
  .page {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
  }

  main {
    flex: 1;
  }
</style>

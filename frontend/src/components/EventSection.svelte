<script lang="ts">
  import type { EventItem } from '../types';
  import EventCard from './EventCard.svelte';

  interface Props {
    upcomingEvents: EventItem[];
    pastEvents: EventItem[];
  }

  let { upcomingEvents, pastEvents }: Props = $props();

  let selectedArea = $state<string>('all');

  const pastAreas = $derived(Array.from(new Set(pastEvents.map((event) => event.area))));

  const filteredPastEvents = $derived(
    selectedArea === 'all' ? pastEvents : pastEvents.filter((event) => event.area === selectedArea),
  );
</script>

<section id="upcoming" class="section">
  <div class="container">
    <div class="section-header">
      <p class="section-eyebrow">Upcoming Events</p>
      <h2 class="section-title">現在募集中のイベント</h2>
      <p class="section-lead">
        参加登録は各イベントの connpass
        ページから受け付けています。気になるイベントにぜひご参加ください！
      </p>
    </div>

    {#if upcomingEvents.length > 0}
      <div class="event-grid upcoming-grid">
        {#each upcomingEvents as event (event.id)}
          <EventCard {event} />
        {/each}
      </div>
    {:else}
      <p class="empty-state">現在募集中のイベントはありません。次回の企画をお楽しみに！</p>
    {/if}
  </div>
</section>

<section id="past" class="section past-section">
  <div class="container">
    <div class="section-header past-header">
      <div>
        <p class="section-eyebrow">Past Events</p>
        <h2 class="section-title">過去の開催イベント</h2>
        <p class="section-lead">
          これまでの
          PHPカンファレンス関西にあわせて開催してきた、前夜祭・アフターハック・交流企画のアーカイブです。
        </p>
      </div>

      {#if pastAreas.length > 1}
        <div class="filter-group" role="group" aria-label="開催エリアで絞り込み">
          <button
            type="button"
            class="filter-btn"
            class:active={selectedArea === 'all'}
            aria-pressed={selectedArea === 'all'}
            onclick={() => (selectedArea = 'all')}
          >
            すべて ({pastEvents.length})
          </button>
          {#each pastAreas as area (area)}
            {@const count = pastEvents.filter((e) => e.area === area).length}
            <button
              type="button"
              class="filter-btn"
              class:active={selectedArea === area}
              aria-pressed={selectedArea === area}
              onclick={() => (selectedArea = area)}
            >
              {area} ({count})
            </button>
          {/each}
        </div>
      {/if}
    </div>

    <div class="event-grid past-grid">
      {#each filteredPastEvents as event (event.id)}
        <EventCard {event} />
      {/each}
    </div>
  </div>
</section>

<style>
  .event-grid {
    display: grid;
    gap: 1.5rem;
  }

  .upcoming-grid {
    grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
  }

  .past-section {
    background: var(--color-surface);
    border-top: 1px solid var(--color-border);
    border-bottom: 1px solid var(--color-border);
  }

  .past-header {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    justify-content: space-between;
    gap: 1.25rem;
  }

  .filter-group {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
  }

  .filter-btn {
    cursor: pointer;
    padding: 0.45rem 0.95rem;
    border-radius: var(--radius-pill);
    border: 1px solid var(--color-border);
    background: var(--color-bg);
    color: var(--color-text-muted);
    font-family: inherit;
    font-size: 0.85rem;
    font-weight: 700;
    transition:
      background-color 0.15s ease,
      color 0.15s ease,
      border-color 0.15s ease;
  }

  .filter-btn:hover {
    border-color: var(--color-primary);
    color: var(--color-primary);
  }

  .filter-btn.active {
    background: var(--color-primary);
    border-color: var(--color-primary);
    color: #ffffff;
  }

  .past-grid {
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  }

  .empty-state {
    padding: 2rem;
    text-align: center;
    border-radius: var(--radius-md);
    background: var(--color-surface);
    border: 1px dashed var(--color-border);
    color: var(--color-text-muted);
  }
</style>

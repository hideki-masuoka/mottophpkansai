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
      <p class="section-index">01</p>
      <h2 class="section-title">現在募集中のイベント</h2>
      <p class="section-lead">
        参加登録は各イベントの connpass
        ページから受け付けています。気になるイベントにぜひご参加ください。
      </p>
    </div>

    {#if upcomingEvents.length > 0}
      <div class="upcoming-grid">
        {#each upcomingEvents as event (event.id)}
          <EventCard {event} />
        {/each}
      </div>
    {:else}
      <p class="empty-state">現在募集中のイベントはありません。次回の企画をお楽しみに。</p>
    {/if}
  </div>
</section>

<section id="past" class="section past-section">
  <div class="container">
    <div class="section-header past-header">
      <div>
        <p class="section-index">02</p>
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
            すべて <span class="filter-count">({pastEvents.length})</span>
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
              {area} <span class="filter-count">({count})</span>
            </button>
          {/each}
        </div>
      {/if}
    </div>

    <div class="past-list">
      {#each filteredPastEvents as event (event.id)}
        <EventCard {event} />
      {/each}
    </div>
  </div>
</section>

<style>
  .upcoming-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 1.25rem;
  }

  .past-section {
    background: var(--color-surface);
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
    gap: 0.4rem;
  }

  .filter-btn {
    cursor: pointer;
    padding: 0.4rem 0.8rem;
    border-radius: var(--radius-sm);
    border: 1px solid var(--color-border-strong);
    background: var(--color-surface);
    color: var(--color-text-muted);
    font-family: inherit;
    font-size: 0.84rem;
    font-weight: 600;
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

  .filter-count {
    font-family: var(--font-mono);
    font-size: 0.85em;
    opacity: 0.85;
  }

  .past-list {
    display: flex;
    flex-direction: column;
    border-top: 1px solid var(--color-border);
  }

  .empty-state {
    padding: 2rem;
    text-align: center;
    border-radius: var(--radius-md);
    background: var(--color-surface-muted);
    border: 1px solid var(--color-border);
    color: var(--color-text-muted);
    font-size: 0.92rem;
  }
</style>

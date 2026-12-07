<script lang="ts">
  import type { EventItem, OfficialConference } from '../types';
  import EventCard from './EventCard.svelte';

  interface Props {
    upcomingEvents: EventItem[];
    pastEvents: EventItem[];
    officialConference?: OfficialConference | null;
    hashtag?: string;
  }

  let {
    upcomingEvents,
    pastEvents,
    officialConference = null,
    hashtag = '#mottophpkansai',
  }: Props = $props();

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
          <EventCard {event} {hashtag} />
        {/each}
      </div>
    {:else}
      <p class="empty-state">現在募集中のイベントはありません。次回の企画をお楽しみに。</p>
    {/if}

    {#if officialConference}
      <aside class="official-conference" aria-labelledby="official-conference-title">
        <div class="official-main">
          <p class="official-kicker">OFFICIAL CONFERENCE</p>
          <h3 id="official-conference-title" class="official-title">
            {officialConference.title}（本編）について
          </h3>
          <dl class="official-meta">
            <div class="official-meta-item">
              <dt>開催日</dt>
              <dd class="official-date">{officialConference.date}</dd>
            </div>
            <div class="official-meta-item">
              <dt>会場</dt>
              <dd>{officialConference.venue}</dd>
            </div>
          </dl>
          <p class="official-summary">{officialConference.summary}</p>
        </div>

        <div class="official-action">
          <a
            href={officialConference.url}
            target="_blank"
            rel="noopener noreferrer"
            class="official-link"
          >
            公式サイトを見る
            <span aria-hidden="true">↗</span>
          </a>
        </div>
      </aside>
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

  /* Official Conference sub-section (styled to align with 2026.kphpug.jp palette) */
  .official-conference {
    margin-top: 2rem;
    padding: 1.5rem 1.75rem;
    border-radius: var(--radius-md);
    border: 1px solid rgba(133, 104, 205, 0.25);
    background: #f6e8fe;
    display: grid;
    grid-template-columns: 1fr auto;
    gap: 1.5rem 2rem;
    align-items: center;
  }

  .official-kicker {
    margin: 0 0 0.35rem;
    font-family: var(--font-mono);
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.08em;
    color: #6a4fb3;
  }

  .official-title {
    margin: 0 0 0.65rem;
    font-size: 1.05rem;
    font-weight: 700;
    color: #2b2538;
    line-height: 1.4;
  }

  .official-meta {
    margin: 0 0 0.65rem;
    display: flex;
    flex-wrap: wrap;
    gap: 0.4rem 1.25rem;
  }

  .official-meta-item {
    display: inline-flex;
    align-items: baseline;
    gap: 0.45rem;
    font-size: 0.84rem;
  }

  .official-meta-item dt {
    font-weight: 600;
    color: #6b6478;
  }

  .official-meta-item dd {
    margin: 0;
    font-weight: 600;
    color: #4b3689;
  }

  .official-date {
    font-family: var(--font-mono);
    font-size: 0.82rem;
  }

  .official-summary {
    margin: 0;
    font-size: 0.88rem;
    color: #2b2538;
    line-height: 1.65;
    max-width: 680px;
  }

  .official-action {
    display: flex;
    align-items: center;
  }

  .official-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.4rem;
    padding: 0.65rem 1.15rem;
    border-radius: var(--radius-sm);
    border: 1px solid #8568cd;
    background: #8568cd;
    color: #ffffff;
    text-decoration: none;
    font-size: 0.86rem;
    font-weight: 600;
    white-space: nowrap;
    transition:
      background-color 0.15s ease,
      border-color 0.15s ease;
  }

  .official-link:hover {
    background: #6a4fb3;
    border-color: #6a4fb3;
  }

  @media (max-width: 760px) {
    .official-conference {
      grid-template-columns: 1fr;
      padding: 1.25rem;
      gap: 1.15rem;
    }

    .official-link {
      width: 100%;
    }
  }
</style>

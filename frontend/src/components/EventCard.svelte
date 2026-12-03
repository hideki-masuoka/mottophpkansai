<script lang="ts">
  import type { EventItem } from '../types';
  import ContributorList from './ContributorList.svelte';

  interface Props {
    event: EventItem;
  }

  let { event }: Props = $props();

  const isUpcoming = $derived(event.status === 'upcoming');
  const sponsors = $derived(event.sponsors ?? []);
  const supporters = $derived(event.supporters ?? []);
  const hasContributors = $derived(sponsors.length > 0 || supporters.length > 0);
</script>

<article class="event-card" class:is-upcoming={isUpcoming}>
  <div class="card-top">
    <span class="status-badge" class:upcoming={isUpcoming} class:past={!isUpcoming}>
      {isUpcoming ? '募集中' : '開催終了'}
    </span>
    <span class="area-badge">{event.area}</span>
  </div>

  <h3 class="event-title">{event.title}</h3>

  <dl class="event-meta">
    <div class="meta-row">
      <dt>日時</dt>
      <dd>{event.displayDate}</dd>
    </div>
    <div class="meta-row">
      <dt>会場</dt>
      <dd>{event.venue}</dd>
    </div>
  </dl>

  <p class="event-summary">{event.summary}</p>

  {#if event.tags.length > 0}
    <ul class="tag-list" aria-label="タグ">
      {#each event.tags as tag (tag)}
        <li class="tag">#{tag}</li>
      {/each}
    </ul>
  {/if}

  {#if hasContributors}
    <div class="contributors-section">
      <ContributorList label="スポンサー" items={sponsors} variant="sponsor" />
      <ContributorList label="開催支援者" items={supporters} variant="supporter" />
    </div>
  {/if}

  <div class="card-footer">
    <a
      href={event.url}
      target="_blank"
      rel="noopener noreferrer"
      class="event-link"
      class:primary={isUpcoming}
    >
      {isUpcoming ? 'connpassで参加登録する' : 'connpassで詳細を見る'}
      <span aria-hidden="true">↗</span>
    </a>
  </div>
</article>

<style>
  .event-card {
    display: flex;
    flex-direction: column;
    height: 100%;
    padding: 1.5rem;
    border-radius: var(--radius-md);
    background: var(--color-surface);
    border: 1px solid var(--color-border);
    box-shadow: var(--shadow-sm);
    transition:
      transform 0.18s ease,
      box-shadow 0.18s ease,
      border-color 0.18s ease;
  }

  .event-card:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-md);
    border-color: rgba(79, 70, 229, 0.35);
  }

  .event-card.is-upcoming {
    border-top: 4px solid var(--color-primary);
    box-shadow: var(--shadow-md);
  }

  .card-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
    margin-bottom: 0.9rem;
  }

  .status-badge {
    display: inline-flex;
    align-items: center;
    padding: 0.22rem 0.7rem;
    border-radius: var(--radius-pill);
    font-size: 0.78rem;
    font-weight: 800;
  }

  .status-badge.upcoming {
    background: var(--color-success-light);
    color: var(--color-success);
  }

  .status-badge.past {
    background: var(--color-surface-muted);
    color: var(--color-text-subtle);
  }

  .area-badge {
    padding: 0.2rem 0.65rem;
    border-radius: var(--radius-pill);
    background: var(--color-accent-light);
    color: var(--color-accent-dark);
    font-size: 0.76rem;
    font-weight: 700;
  }

  .event-title {
    margin: 0 0 0.85rem;
    font-size: 1.12rem;
    font-weight: 800;
    line-height: 1.4;
    color: var(--color-text);
  }

  .event-meta {
    margin: 0 0 1rem;
    padding: 0.75rem 0.9rem;
    border-radius: var(--radius-sm);
    background: var(--color-bg);
    display: grid;
    gap: 0.35rem;
  }

  .meta-row {
    display: grid;
    grid-template-columns: 3rem 1fr;
    gap: 0.5rem;
    font-size: 0.86rem;
  }

  .meta-row dt {
    font-weight: 700;
    color: var(--color-text-subtle);
  }

  .meta-row dd {
    margin: 0;
    color: var(--color-text);
    font-weight: 500;
  }

  .event-summary {
    margin: 0 0 1rem;
    font-size: 0.92rem;
    color: var(--color-text-muted);
    flex-grow: 1;
  }

  .tag-list {
    display: flex;
    flex-wrap: wrap;
    gap: 0.4rem;
    list-style: none;
    margin: 0 0 1.25rem;
    padding: 0;
  }

  .tag {
    padding: 0.18rem 0.55rem;
    border-radius: 6px;
    background: var(--color-primary-light);
    color: var(--color-primary-dark);
    font-size: 0.76rem;
    font-weight: 600;
  }

  .contributors-section {
    display: flex;
    flex-direction: column;
    gap: 0.85rem;
    margin: 0 0 1.25rem;
    padding-top: 0.9rem;
    border-top: 1px dashed var(--color-border);
  }

  .card-footer {
    margin-top: auto;
  }

  .event-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.4rem;
    width: 100%;
    padding: 0.72rem 1rem;
    border-radius: var(--radius-sm);
    border: 1px solid var(--color-border);
    background: var(--color-surface);
    color: var(--color-primary-dark);
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 700;
    transition:
      background-color 0.15s ease,
      border-color 0.15s ease,
      color 0.15s ease;
  }

  .event-link:hover {
    border-color: var(--color-primary);
    background: var(--color-primary-light);
  }

  .event-link.primary {
    border-color: transparent;
    background: var(--color-primary);
    color: #ffffff;
  }

  .event-link.primary:hover {
    background: var(--color-primary-dark);
  }
</style>

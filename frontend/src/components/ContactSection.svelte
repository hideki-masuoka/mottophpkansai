<script lang="ts">
  import type { SiteConfig } from '../types';

  interface Props {
    site: SiteConfig;
  }

  let { site }: Props = $props();
</script>

<section id="contact" class="section contact-section">
  <div class="container">
    <div class="contact-panel">
      <div class="contact-main">
        <p class="section-index">05</p>
        <h2 class="section-title">お問い合わせ・最新情報</h2>
        <p class="contact-text">
          イベントに関するご質問や企画のご相談は、お問い合わせフォームよりお気軽にご連絡ください。最新情報や当日の様子はハッシュタグでも発信しています。
        </p>

        <div class="hashtag-row" aria-label="ハッシュタグ">
          <span class="hashtag primary">{site.hashtag}</span>
          {#each site.relatedHashtags as tag (tag)}
            <span class="hashtag">{tag}</span>
          {/each}
        </div>
      </div>

      <div class="contact-actions">
        <a href={site.contactFormUrl} target="_blank" rel="noopener noreferrer" class="contact-btn">
          Googleフォームで問い合わせる
          <span aria-hidden="true">↗</span>
        </a>

        {#each site.socialLinks as link (link.url)}
          <a href={link.url} target="_blank" rel="noopener noreferrer" class="social-btn">
            {link.label}
            <span aria-hidden="true">↗</span>
          </a>
        {/each}
      </div>
    </div>

    <p class="disclaimer">{site.disclaimer}</p>
  </div>
</section>

<style>
  .contact-section {
    border-bottom: none;
  }

  .contact-panel {
    display: grid;
    grid-template-columns: 1.4fr 0.8fr;
    gap: 2rem;
    align-items: center;
    padding: 2.25rem;
    border-radius: var(--radius-md);
    border: 1px solid var(--color-border);
    background: var(--color-surface-muted);
  }

  .contact-text {
    margin: 0 0 1.25rem;
    color: var(--color-text-muted);
    font-size: 0.94rem;
    line-height: 1.7;
  }

  .hashtag-row {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
  }

  .hashtag {
    padding: 0.22rem 0.6rem;
    border-radius: var(--radius-sm);
    border: 1px solid var(--color-border-strong);
    background: var(--color-surface);
    color: var(--color-text-muted);
    font-family: var(--font-mono);
    font-size: 0.8rem;
    font-weight: 500;
  }

  .hashtag.primary {
    border-color: var(--color-primary);
    color: var(--color-primary-dark);
    background: var(--color-primary-light);
    font-weight: 600;
  }

  .contact-actions {
    display: flex;
    flex-direction: column;
    gap: 0.65rem;
  }

  .contact-btn,
  .social-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.45rem;
    padding: 0.72rem 1.15rem;
    border-radius: var(--radius-sm);
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 600;
    transition:
      background-color 0.15s ease,
      border-color 0.15s ease,
      color 0.15s ease;
  }

  .contact-btn {
    background: var(--color-primary);
    border: 1px solid var(--color-primary);
    color: #ffffff;
  }

  .contact-btn:hover {
    background: var(--color-primary-dark);
    border-color: var(--color-primary-dark);
  }

  .social-btn {
    background: var(--color-surface);
    border: 1px solid var(--color-border-strong);
    color: var(--color-text);
  }

  .social-btn:hover {
    border-color: var(--color-primary);
    color: var(--color-primary);
    background: var(--color-primary-light);
  }

  .disclaimer {
    margin: 1.25rem 0 0;
    font-size: 0.8rem;
    color: var(--color-text-subtle);
    line-height: 1.6;
  }

  @media (max-width: 820px) {
    .contact-panel {
      grid-template-columns: 1fr;
      padding: 1.5rem;
      gap: 1.5rem;
    }
  }
</style>

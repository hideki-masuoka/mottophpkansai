<script lang="ts">
  interface Feature {
    icon: string;
    title: string;
    body: string;
  }

  const features: Feature[] = [
    {
      icon: '🎉',
      title: 'カンファレンス前後をもっと濃く',
      body: '前夜祭やアフターハックなど、本編の前後に語り合い・手を動かせる場を用意しています。',
    },
    {
      icon: '🤝',
      title: 'どなたでも参加OK',
      body: 'PHPカンファレンス関西の参加者はもちろん、本編に参加できない方や初参加の方も大歓迎です。',
    },
    {
      icon: '🗾',
      title: '関西の街ごと楽しむ企画',
      body: '京都・神戸・大阪など開催地の魅力を味わいながら、エンジニア同士の新しいつながりを広げます。',
    },
  ];
</script>

<section id="about" class="section">
  <div class="container">
    <div class="section-header">
      <p class="section-eyebrow">About Community</p>
      <h2 class="section-title">mottophpkansai とは</h2>
      <p class="section-lead">
        PHPカンファレンス関西の来場者体験をさらに良くするために集まった、有志による非公式コミュニティイベントです。
      </p>
    </div>

    <div class="feature-grid">
      {#each features as feature (feature.title)}
        <div class="feature-card">
          <div class="feature-icon" aria-hidden="true">{feature.icon}</div>
          <h3 class="feature-title">{feature.title}</h3>
          <p class="feature-body">{feature.body}</p>
        </div>
      {/each}
    </div>
  </div>
</section>

<style>
  .feature-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 1.5rem;
  }

  .feature-card {
    padding: 1.75rem;
    border-radius: var(--radius-md);
    background: var(--color-surface);
    border: 1px solid var(--color-border);
    box-shadow: var(--shadow-sm);
  }

  .feature-icon {
    display: grid;
    place-items: center;
    width: 3rem;
    height: 3rem;
    margin-bottom: 1rem;
    border-radius: 12px;
    background: var(--color-primary-light);
    font-size: 1.4rem;
  }

  .feature-title {
    margin: 0 0 0.5rem;
    font-size: 1.08rem;
    font-weight: 800;
  }

  .feature-body {
    margin: 0;
    font-size: 0.92rem;
    color: var(--color-text-muted);
  }
</style>

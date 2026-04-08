{extends file="layout.tpl"}

{block name="title"}Главная — Блог{/block}

{block name="content"}
    <h1 class="page-title">Последние статьи</h1>

    {foreach $categories as $category}
        <section class="category-section">
            <div class="category-section__header">
                <h2 class="category-section__title">{$category.name|escape}</h2>
                <a href="/category/{$category.id}" class="btn btn--outline">Все статьи</a>
            </div>
            {if $category.description}
                <p class="category-section__desc">{$category.description|escape}</p>
            {/if}

            <div class="posts-grid">
                {foreach $category.posts as $post}
                    <article class="post-card">
                        {if $post.image}
                            <img src="{$post.image|escape}" alt="{$post.title|escape}" class="post-card__image" loading="lazy">
                        {/if}
                        <div class="post-card__body">
                            <h3 class="post-card__title">
                                <a href="/post/{$post.id}">{$post.title|escape}</a>
                            </h3>
                            <p class="post-card__desc">{$post.description|escape}</p>
                            <div class="post-card__meta">
                                <span>{$post.created_at|date_format:"%d.%m.%Y"}</span>
                                <span>{$post.views|escape} просмотров</span>
                            </div>
                        </div>
                    </article>
                {/foreach}
            </div>
        </section>
    {foreachelse}
        <p>Пока нет статей.</p>
    {/foreach}
{/block}

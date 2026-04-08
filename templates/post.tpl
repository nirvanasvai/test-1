{extends file="layout.tpl"}

{block name="title"}{$post.title|escape} — Блог{/block}

{block name="content"}
    <article class="post">
        {if $post.image}
            <img src="{$post.image|escape}" alt="{$post.title|escape}" class="post__image">
        {/if}

        <h1 class="post__title">{$post.title|escape}</h1>

        <div class="post__meta">
            <span>{$post.created_at|date_format:"%d.%m.%Y"}</span>
            <span>{$post.views} просмотров</span>
            <span>
                {foreach $post.categories as $cat}
                    <a href="/category/{$cat.id}" class="tag">{$cat.name|escape}</a>
                {/foreach}
            </span>
        </div>

        <p class="post__desc">{$post.description|escape}</p>

        <div class="post__body">
            {$post.body}
        </div>
    </article>

    {if $related}
        <section class="related">
            <h2 class="related__title">Похожие статьи</h2>
            <div class="posts-grid">
                {foreach $related as $rpost}
                    <article class="post-card">
                        {if $rpost.image}
                            <img src="{$rpost.image|escape}" alt="{$rpost.title|escape}" class="post-card__image" loading="lazy">
                        {/if}
                        <div class="post-card__body">
                            <h3 class="post-card__title">
                                <a href="/post/{$rpost.id}">{$rpost.title|escape}</a>
                            </h3>
                            <p class="post-card__desc">{$rpost.description|escape}</p>
                        </div>
                    </article>
                {/foreach}
            </div>
        </section>
    {/if}
{/block}

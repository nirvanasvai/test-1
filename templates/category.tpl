{extends file="layout.tpl"}

{block name="title"}{$category.name|escape} — Блог{/block}

{block name="content"}
    <h1 class="page-title">{$category.name|escape}</h1>
    {if $category.description}
        <p class="page-desc">{$category.description|escape}</p>
    {/if}

    <div class="sort-bar">
        <span>Сортировка:</span>
        <a href="/category/{$category.id}?sort=date"
           class="btn btn--small{if $sort === 'date'} btn--active{/if}">По дате</a>
        <a href="/category/{$category.id}?sort=views"
           class="btn btn--small{if $sort === 'views'} btn--active{/if}">По просмотрам</a>
    </div>

    <div class="posts-grid">
        {foreach $posts as $post}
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
        {foreachelse}
            <p>В этой категории пока нет статей.</p>
        {/foreach}
    </div>

    {if $pagination.total > 1}
        <nav class="pagination" aria-label="Навигация по страницам">
            {if $pagination.current > 1}
                <a href="/category/{$category.id}?sort={$sort}&page={$pagination.current - 1}" class="pagination__link">&laquo; Назад</a>
            {/if}

            {for $p = 1 to $pagination.total}
                {if $p === $pagination.current}
                    <span class="pagination__link pagination__link--active">{$p}</span>
                {else}
                    <a href="/category/{$category.id}?sort={$sort}&page={$p}" class="pagination__link">{$p}</a>
                {/if}
            {/for}

            {if $pagination.current < $pagination.total}
                <a href="/category/{$category.id}?sort={$sort}&page={$pagination.current + 1}" class="pagination__link">Вперёд &raquo;</a>
            {/if}
        </nav>
    {/if}
{/block}

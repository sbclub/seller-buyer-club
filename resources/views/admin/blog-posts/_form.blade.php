@php
    /** @var \App\Models\BlogPost $post */
    $tz = config('app.display_timezone');
    $publishedValue = old('published_at', $post->published_at?->copy()->timezone($tz)->format('Y-m-d\TH:i'));
    $tagsValue = old('tags', $post->exists ? $post->tags->pluck('name')->implode(', ') : '');
    $relatedIds = collect(old('related_post_ids', $post->exists ? $post->relatedPosts->pluck('id')->all() : []))->values()->all();
    $statusValue = old('status', $post->status?->value ?? 'draft');
    $contentError = $errors->first('content');
@endphp

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
    <link href="{{ asset('assets/admin/css/blog.css') }}" rel="stylesheet">
@endpush

<div class="row g-4"
     x-data="blogPostForm({
        title: {{ Js::from(old('title', $post->title)) }},
        slug: {{ Js::from(old('slug', $post->slug)) }},
        excerpt: {{ Js::from(old('excerpt', $post->excerpt)) }},
        metaTitle: {{ Js::from(old('meta_title', $post->meta_title)) }},
        metaDescription: {{ Js::from(old('meta_description', $post->meta_description)) }},
        tags: {{ Js::from($tagsValue) }},
        status: {{ Js::from($statusValue) }},
        publishedAt: {{ Js::from($publishedValue) }},
        related: {{ Js::from($relatedIds) }},
        maxRelated: {{ $maxRelated }},
        wasLive: {{ Js::from($post->exists && $post->isLive()) }},
        siteUrl: {{ Js::from(url('/blog')) }},
     })">

    {{-- ── Main column ── --}}
    <div class="col-xl-8">
        <x-admin.form-card title="Article" description="The headline, URL and body readers will see.">
            <div class="mb-3 form-group">
                <label for="title" class="form-label fw-medium text-dark">Title <span class="text-danger">*</span></label>
                <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}" x-model="title" maxlength="255" required
                       class="form-control form-control-lg @error('title') is-invalid @enderror"
                       placeholder="e.g. How to choose the right cricket bat manufacturer">
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3 form-group">
                <label for="slug" class="form-label fw-medium text-dark">URL slug</label>
                <div class="input-group">
                    <span class="input-group-text text-muted small">/blog/</span>
                    <input type="text" id="slug" name="slug" value="{{ old('slug', $post->slug) }}" x-model="slug" maxlength="255"
                           class="form-control @error('slug') is-invalid @enderror" :placeholder="autoSlug || 'generated-from-title'">
                    @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-text">Leave blank to create it from the title. Changing it later breaks links that were already shared.</div>
            </div>

            <div class="mb-3 form-group">
                <div class="d-flex justify-content-between">
                    <label for="excerpt" class="form-label fw-medium text-dark">Short summary</label>
                    <small class="text-muted" :class="{ 'text-danger': excerpt.length > 500 }"><span x-text="excerpt.length"></span>/500</small>
                </div>
                <textarea id="excerpt" name="excerpt" rows="3" x-model="excerpt" maxlength="500"
                          class="form-control @error('excerpt') is-invalid @enderror"
                          placeholder="One or two sentences shown on blog cards and in search results.">{{ old('excerpt', $post->excerpt) }}</textarea>
                @error('excerpt')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text">Optional. If empty, the start of the article is used.</div>
            </div>

            <div class="form-group mb-0">
                <div class="d-flex justify-content-between align-items-end mb-2 flex-wrap gap-2">
                    <label for="content" class="form-label fw-medium text-dark mb-0">Content <span class="text-danger">*</span></label>
                    @if($linkablePosts->isNotEmpty())
                        <div class="blog-link-helper d-flex gap-2 align-items-center" data-blog-link-helper>
                            <select class="form-select form-select-sm" data-link-select aria-label="Choose an article to link to">
                                <option value="">Link to another article…</option>
                                @foreach($linkablePosts as $linkable)
                                    <option value="{{ $linkable['url'] }}">{{ $linkable['title'] }}{{ $linkable['live'] ? '' : ' (not published)' }}</option>
                                @endforeach
                            </select>
                            <button type="button" class="btn btn-sm btn-outline-primary text-nowrap" data-link-insert>
                                <i class="bi bi-link-45deg"></i> Insert link
                            </button>
                        </div>
                    @endif
                </div>
                <div id="content-editor" class="blog-editor d-none @if($contentError) is-invalid @endif"></div>
                <textarea id="content" name="content" rows="14" class="form-control font-monospace small @error('content') is-invalid @enderror"
                          placeholder="Write the article. HTML is allowed.">{{ old('content', $post->content) }}</textarea>
                <div class="text-danger small mt-1" data-content-error @if(! $contentError) hidden @endif>{{ $contentError ?: 'Please write the article content.' }}</div>
                <div class="form-text">Select text and use “Insert link” to link it to another article. Use headings (H2, H3) to break up long posts.</div>
            </div>
        </x-admin.form-card>

        <x-admin.form-card title="Search engine listing" description="How this post appears on Google. Leave blank to use the title and summary.">
            <div class="blog-serp mb-4" aria-hidden="true">
                <div class="blog-serp-url" x-text="siteUrl + '/' + (slug || autoSlug || 'your-post')"></div>
                <div class="blog-serp-title" x-text="(metaTitle || title || 'Post title') + ' - Seller Buyer Club'"></div>
                <div class="blog-serp-desc" x-text="metaDescription || excerpt || 'A short summary of the article will appear here.'"></div>
            </div>
            <div class="row g-3">
                <div class="col-md-12 form-group">
                    <div class="d-flex justify-content-between">
                        <label for="meta_title" class="form-label fw-medium text-dark">SEO title</label>
                        <small :class="metaTitle.length > 60 ? 'text-warning' : 'text-muted'"><span x-text="metaTitle.length"></span>/60 recommended</small>
                    </div>
                    <input type="text" id="meta_title" name="meta_title" value="{{ old('meta_title', $post->meta_title) }}" x-model="metaTitle" maxlength="255" class="form-control @error('meta_title') is-invalid @enderror" :placeholder="title">
                    @error('meta_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-12 form-group">
                    <div class="d-flex justify-content-between">
                        <label for="meta_description" class="form-label fw-medium text-dark">SEO description</label>
                        <small :class="metaDescription.length > 160 ? 'text-warning' : 'text-muted'"><span x-text="metaDescription.length"></span>/160 recommended</small>
                    </div>
                    <textarea id="meta_description" name="meta_description" rows="2" x-model="metaDescription" maxlength="320" class="form-control @error('meta_description') is-invalid @enderror" :placeholder="excerpt">{{ old('meta_description', $post->meta_description) }}</textarea>
                    @error('meta_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </x-admin.form-card>
    </div>

    {{-- ── Sidebar ── --}}
    <div class="col-xl-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom px-4 py-3"><h5 class="mb-0 fw-bold text-dark">Publish</h5></div>
            <div class="card-body p-4">
                <div class="mb-3 form-group">
                    <span class="form-label fw-medium text-dark d-block">Status <span class="text-danger">*</span></span>
                    <div class="btn-group w-100" role="group" aria-label="Post status">
                        <input type="radio" class="btn-check" name="status" id="status_draft" value="draft" x-model="status" @checked($statusValue === 'draft')>
                        <label class="btn btn-outline-secondary" for="status_draft"><i class="bi bi-pencil me-1"></i> Draft</label>
                        <input type="radio" class="btn-check" name="status" id="status_published" value="published" x-model="status" @checked($statusValue === 'published')>
                        <label class="btn btn-outline-success" for="status_published"><i class="bi bi-globe me-1"></i> Published</label>
                    </div>
                    @error('status')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3 form-group">
                    <label for="published_at" class="form-label fw-medium text-dark">Publish date</label>
                    <input type="datetime-local" id="published_at" name="published_at" value="{{ $publishedValue }}" x-model="publishedAt" class="form-control @error('published_at') is-invalid @enderror">
                    @error('published_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text">{{ now($tz)->format('T') }} time. Leave empty to publish now; pick a future time to schedule.</div>
                </div>

                <div class="form-check form-switch mb-3">
                    <input type="hidden" name="is_featured" value="0">
                    <input class="form-check-input" type="checkbox" role="switch" id="is_featured" name="is_featured" value="1" @checked(old('is_featured', $post->is_featured))>
                    <label class="form-check-label" for="is_featured">Feature on the blog home</label>
                </div>

                <div class="alert small py-2 mb-3" :class="publishNote.css" x-text="publishNote.text"></div>

                <button type="submit" class="btn btn-primary w-100" data-submit-button>
                    <i class="bi me-1" :class="publishNote.icon"></i><span x-text="publishNote.button"></span>
                </button>
                @if($post->exists && $post->isLive())
                    <a href="{{ $post->url() }}" target="_blank" rel="noopener" class="btn btn-light border w-100 mt-2"><i class="bi bi-box-arrow-up-right me-1"></i> View on website</a>
                @endif
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-dark">Category &amp; tags</h5>
                @can('blog_category.view')
                    <a href="{{ route('admin.blog-categories.index') }}" class="small">Manage</a>
                @endcan
            </div>
            <div class="card-body p-4">
                <div class="mb-3 form-group">
                    <label for="blog_category_id" class="form-label fw-medium text-dark">Category</label>
                    <select id="blog_category_id" name="blog_category_id" class="form-select @error('blog_category_id') is-invalid @enderror">
                        <option value="">Uncategorised</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('blog_category_id', $post->blog_category_id) === $category->id)>{{ $category->name }}{{ $category->is_active ? '' : ' (hidden)' }}</option>
                        @endforeach
                    </select>
                    @error('blog_category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    @if($categories->isEmpty())
                        <div class="form-text">No categories yet. @can('blog_category.create')<a href="{{ route('admin.blog-categories.create') }}">Create one</a>.@endcan</div>
                    @endif
                </div>

                <div class="form-group mb-0">
                    <label for="tags" class="form-label fw-medium text-dark">Tags</label>
                    <input type="text" id="tags" name="tags" value="{{ $tagsValue }}" x-model="tags" maxlength="500" class="form-control @error('tags') is-invalid @enderror" placeholder="sourcing, cricket, MOQ">
                    @error('tags')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text">Separate with commas. Posts that share tags link to each other.</div>
                    @if($tagSuggestions->isNotEmpty())
                        <div class="d-flex flex-wrap gap-1 mt-2">
                            @foreach($tagSuggestions as $suggestion)
                                <button type="button" class="btn btn-sm blog-tag-chip" @click="addTag({{ Js::from($suggestion) }})" :disabled="hasTag({{ Js::from($suggestion) }})">+ {{ $suggestion }}</button>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom px-4 py-3"><h5 class="mb-0 fw-bold text-dark">Featured image</h5></div>
            <div class="card-body p-4">
                <x-admin.file-upload name="featured_image" label="Image" accept=".jpg,.jpeg,.png,.webp"
                    :existing-images="$post->featuredImageUrl() ? [$post->featuredImageUrl()] : []"
                    :max-size="4 * 1024 * 1024"
                    help="JPG, PNG or WEBP, up to 4 MB. 1200×630 works best." />
                @if($post->featured_image)
                    <div class="form-check mb-3">
                        <input type="hidden" name="remove_featured_image" value="0">
                        <input class="form-check-input" type="checkbox" id="remove_featured_image" name="remove_featured_image" value="1" @checked(old('remove_featured_image'))>
                        <label class="form-check-label small" for="remove_featured_image">Remove the current image</label>
                    </div>
                @endif
                <x-admin.input name="featured_image_alt" label="Image description (alt text)" :value="$post->featured_image_alt" maxlength="255" help="Describe the image for screen readers and Google." />
                <div class="form-text mt-n2">No image? The blog shows a branded SBC placeholder.</div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom px-4 py-3 d-flex justify-content-between">
                <h5 class="mb-0 fw-bold text-dark">Related articles</h5>
                <small class="text-muted"><span x-text="related.length"></span>/{{ $maxRelated }}</small>
            </div>
            <div class="card-body p-4">
                <p class="small text-muted">Shown at the end of this post. Empty slots are filled automatically with posts from the same category or tags.</p>
                @if($linkablePosts->isEmpty())
                    <p class="small text-muted mb-0 fst-italic">No other posts yet.</p>
                @else
                    <input type="search" class="form-control form-control-sm mb-2" placeholder="Search posts…" x-model="relatedSearch" aria-label="Search related posts">
                    <div class="blog-related-list">
                        @foreach($linkablePosts as $linkable)
                            <label class="blog-related-item" x-show="matches({{ Js::from($linkable['title']) }})">
                                <input type="checkbox" class="form-check-input mt-0" name="related_post_ids[]" value="{{ $linkable['id'] }}" @checked(in_array($linkable['id'], $relatedIds, true))
                                       x-model="related" :disabled="!related.includes({{ Js::from($linkable['id']) }}) && related.length >= maxRelated">
                                <span>{{ $linkable['title'] }}@unless($linkable['live'])<em class="text-muted"> · not published</em>@endunless</span>
                            </label>
                        @endforeach
                    </div>
                @endif
                @error('related_post_ids')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
                @error('related_post_ids.*')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('blogPostForm', (initial) => ({
                ...initial,
                title: initial.title ?? '',
                slug: initial.slug ?? '',
                excerpt: initial.excerpt ?? '',
                metaTitle: initial.metaTitle ?? '',
                metaDescription: initial.metaDescription ?? '',
                tags: initial.tags ?? '',
                publishedAt: initial.publishedAt ?? '',
                relatedSearch: '',

                get autoSlug() {
                    return this.title.toLowerCase().normalize('NFKD').replace(/[̀-ͯ]/g, '')
                        .replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 120);
                },

                get publishNote() {
                    if (this.status === 'draft') {
                        return { css: 'alert-secondary', icon: 'bi-save', button: 'Save draft', text: 'Drafts are only visible in the admin panel.' };
                    }
                    if (this.publishedAt && new Date(this.publishedAt) > new Date()) {
                        return { css: 'alert-info', icon: 'bi-clock', button: 'Schedule post', text: 'Will go live automatically at the publish date.' };
                    }
                    if (this.wasLive) {
                        return { css: 'alert-success', icon: 'bi-check2-circle', button: 'Update post', text: 'This post is live. Changes show on the blog right after saving.' };
                    }
                    return { css: 'alert-success', icon: 'bi-globe', button: 'Publish now', text: 'Will be visible on the blog right after saving.' };
                },

                tagList() {
                    return this.tags.split(',').map((t) => t.trim()).filter(Boolean);
                },
                hasTag(tag) {
                    return this.tagList().some((t) => t.toLowerCase() === tag.toLowerCase());
                },
                addTag(tag) {
                    if (!this.hasTag(tag)) this.tags = [...this.tagList(), tag].join(', ');
                },
                matches(title) {
                    return !this.relatedSearch || title.toLowerCase().includes(this.relatedSearch.toLowerCase());
                },
            }));
        });

        // Rich-text editor. If Quill fails to load, the plain textarea stays usable.
        (function () {
            const textarea = document.getElementById('content');
            const holder = document.getElementById('content-editor');
            const errorBox = document.querySelector('[data-content-error]');
            if (!window.Quill || !textarea || !holder) return;

            holder.classList.remove('d-none');
            textarea.classList.add('d-none');

            const quill = new Quill(holder, {
                theme: 'snow',
                placeholder: 'Write your article…',
                modules: {
                    toolbar: [
                        [{ header: [2, 3, 4, false] }],
                        ['bold', 'italic', 'underline', 'strike'],
                        [{ list: 'ordered' }, { list: 'bullet' }],
                        ['blockquote', 'code-block', 'link'],
                        ['clean'],
                    ],
                },
            });

            if (textarea.value.trim()) {
                quill.setContents(quill.clipboard.convert({ html: textarea.value }), 'silent');
            }

            // getSemanticHTML() turns ordinary spaces into &nbsp;, which stops lines from wrapping.
            const html = () => quill.getSemanticHTML().replace(/&nbsp;/g, ' ');
            const isEmpty = () => quill.getText().trim() === '';

            quill.on('text-change', () => {
                textarea.value = isEmpty() ? '' : html();
                if (!isEmpty()) {
                    holder.classList.remove('is-invalid');
                    if (errorBox) errorBox.hidden = true;
                }
            });

            // Insert a link to another article at the cursor (or around the selected text).
            const helper = document.querySelector('[data-blog-link-helper]');
            if (helper) {
                const select = helper.querySelector('[data-link-select]');
                helper.querySelector('[data-link-insert]').addEventListener('click', () => {
                    const option = select.selectedOptions[0];
                    if (!option || !option.value) { select.focus(); return; }
                    const range = quill.getSelection(true);
                    const label = option.textContent.replace(/ \(not published\)$/, '');
                    if (range.length > 0) {
                        quill.formatText(range.index, range.length, 'link', option.value, 'user');
                    } else {
                        quill.insertText(range.index, label, { link: option.value }, 'user');
                        quill.setSelection(range.index + label.length, 0, 'user');
                    }
                    select.value = '';
                });
            }

            textarea.form.addEventListener('submit', (event) => {
                textarea.value = isEmpty() ? '' : html();
                if (isEmpty()) {
                    event.preventDefault();
                    holder.classList.add('is-invalid');
                    if (errorBox) errorBox.hidden = false;
                    holder.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    quill.focus();
                }
            });
        })();

        // Prevent double submits (e.g. slow image uploads).
        document.querySelectorAll('form[data-blog-post-form]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                if (event.defaultPrevented || !form.checkValidity()) return;
                const button = form.querySelector('[data-submit-button]');
                if (button) { button.disabled = true; button.insertAdjacentHTML('afterbegin', '<span class="spinner-border spinner-border-sm me-2"></span>'); }
            });
        });
    </script>
@endpush

import { Piece } from 'piecesjs';

interface Params {
	action: string;
	nonce: string;
	postsPerPage: number;
	offset: number;
	postType: string;
	filters?: string;
}

declare const cinq: {
	ajax_url: string;
	nonce: string;
};

class LoadMorePosts extends Piece {
	postType!: string;
	foundPosts!: number;
	postsPerPage!: number;
	action!: string;
	$container!: HTMLElement;
	$button!: HTMLElement;

	get loading() {
		return this.hasAttribute('loading');
	}

	get offset() {
		const baseOffset = parseInt(this.getAttribute('data-initial-offset') || '0', 10);

		return baseOffset + this.domAttrAll('post', this.$container).length;
	}

	set loading(value: boolean) {
		this.toggleAttribute('loading', value);
		this.$button?.setAttribute('aria-busy', value ? 'true' : 'false');
	}

	constructor() {
		super('LoadMorePosts');
	}

	mount(): void {
		this.postType = this.getAttribute('data-post-type') || 'post';
		this.postsPerPage = parseInt(this.getAttribute('data-posts-per-page') || '9', 10);
		this.foundPosts = parseInt(this.getAttribute('data-found-posts') || '0', 10);
		this.action = this.getAttribute('action') || 'load_more_posts';

		this.$container = this.domAttr('container') as HTMLElement;
		this.$button = this.domAttr('button') as HTMLElement;

		this.on('click', this.$button, this.load);
	}

	async load() {
		this.loading = true;

		const response = await this.fetch();
		const data = await response.json();

		this.insert(data);
		this.loading = false;
	}

	fetch() {
		const url = new URL(cinq.ajax_url);
		const searchParams = new URLSearchParams();

		const params: Params = {
			action: this.action,
			nonce: cinq.nonce,
			postsPerPage: this.postsPerPage,
			offset: this.offset,
			postType: this.postType,
		};

		if (this.domAttrAll('filter')) {
			const inputs = this.domAttrAll('filter') as HTMLInputElement[];

			if (inputs.length) {
				const filters = Array.from(inputs).map((el: HTMLInputElement) => ({
					key: el.name,
					value: el.value,
				}));
				params.filters = JSON.stringify(filters);
			}
		}

		(Object.keys(params) as Array<keyof Params>).forEach((key) => {
			const value = params[key];

			if (value !== undefined) {
				searchParams.append(key, String(value));
			}
		});

		url.search = searchParams.toString();

		return fetch(url);
	}

	insert({ html, foundPosts }: { html?: string; foundPosts?: number }) {
		if (foundPosts !== undefined) {
			this.foundPosts = foundPosts;
		}

		if (!html) {
			return;
		}

		this.$container.insertAdjacentHTML('beforeend', JSON.parse(html));

		if (this.offset >= this.foundPosts) {
			this.$button.style.setProperty('display', 'none');
		}
	}

	unmount(): void {
		this.off('click', this.$button, this.load);
	}
}

customElements.define('cinq-load-more-posts', LoadMorePosts);

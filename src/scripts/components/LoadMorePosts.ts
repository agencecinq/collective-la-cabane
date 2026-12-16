import { Piece } from "piecesjs";

/**
 * Data the theme prints for its main script module
 * (`script_module_data_{$module_id}` filter in includes/Setup/Enqueue.php).
 */
const { ajaxUrl } = JSON.parse(
	document.getElementById("wp-script-module-data-collective-la-cabane-main")?.textContent ?? "{}",
) as { ajaxUrl?: string };

/**
 * Appends the next page of a list from the `load_more_posts` AJAX action.
 *
 * Markup: `data-dom="container"` receives the items (`data-dom="post"`),
 * `data-dom="button"` loads the next page, `data-dom="filter"` fields are
 * sent as filters.
 */
class LoadMorePosts extends Piece {
	#postType = "post";
	#foundPosts = 0;
	#postsPerPage = 9;
	#action = "load_more_posts";
	#$container!: HTMLElement;
	#$button!: HTMLButtonElement;

	constructor() {
		super("LoadMorePosts");
	}

	get #offset(): number {
		const initialOffset = parseInt(this.dataset.initialOffset ?? "0", 10);

		return initialOffset + this.domAttrAll("post", this.#$container).length;
	}

	set #loading(loading: boolean) {
		this.toggleAttribute("loading", loading);
		this.#$button.ariaBusy = loading.toString();
	}

	mount(): void {
		this.#postType = this.dataset.postType ?? this.#postType;
		this.#postsPerPage = parseInt(this.dataset.postsPerPage ?? "9", 10);
		this.#foundPosts = parseInt(this.dataset.foundPosts ?? "0", 10);
		this.#action = this.getAttribute("action") ?? this.#action;

		this.#$container = this.domAttr("container") as HTMLElement;
		this.#$button = this.domAttr("button") as HTMLButtonElement;

		this.on("click", this.#$button, this.#handleClick);
	}

	unmount(): void {
		this.off("click", this.#$button, this.#handleClick);
	}

	#handleClick = async (): Promise<void> => {
		this.#loading = true;

		try {
			const response = await fetch(this.#url());
			const { html, foundPosts } = (await response.json()) as {
				html?: string;
				foundPosts?: number;
			};

			this.#insert(html, foundPosts);
		} finally {
			this.#loading = false;
		}
	};

	#url(): URL {
		const url = new URL(ajaxUrl ?? "/wp-admin/admin-ajax.php", window.location.origin);
		const filters = this.domAttrAll<HTMLInputElement>("filter").map(({ name, value }) => ({
			key: name,
			value,
		}));

		url.searchParams.set("action", this.#action);
		url.searchParams.set("postType", this.#postType);
		url.searchParams.set("postsPerPage", this.#postsPerPage.toString());
		url.searchParams.set("offset", this.#offset.toString());

		if (filters.length) {
			url.searchParams.set("filters", JSON.stringify(filters));
		}

		return url;
	}

	#insert(html?: string, foundPosts?: number): void {
		if (foundPosts !== undefined) {
			this.#foundPosts = foundPosts;
		}

		if (html) {
			this.#$container.insertAdjacentHTML("beforeend", html);
		}

		this.#$button.hidden = this.#offset >= this.#foundPosts;
	}
}

customElements.define("cinq-load-more-posts", LoadMorePosts);

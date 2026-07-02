import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import viteSvgSpriteWrapper from "vite-svg-sprite-wrapper";
import viteCompression from "vite-plugin-compression";
import tailwindcss from "@tailwindcss/vite";

export default defineConfig({
	base: "",
	build: {
		manifest: true,
		outDir: "dist",
		assetsDir: "src",
		rollupOptions: {
			output: {
				manualChunks(id) {
					if (id.includes("node_modules/piecesjs")) {
						return "piecesjs";
					}
				},
			},
		},
	},
	plugins: [
		tailwindcss(),
		laravel({
			publicDirectory: "dist",
			input: [
				"src/stylesheets/styles.css",
				"src/scripts/app.js",
				"src/img/svg/logo.svg",
				"src/img/png/cabane-house.png",
				"src/img/png/logo-cabane-trim.png",
				"src/img/png/star-yellow.png",
				"src/img/png/star-teal.png",
				"src/img/png/star-teal2.png",
				"src/img/png/star-blue.png",
				"src/img/png/star-blue2.png",
			],
			refresh: ["**/*.php", "**/*.twig"],
		}),
		viteSvgSpriteWrapper({
			icons: "src/icons/*.svg",
			outputDir: "public",
		}),
		viteCompression(),
	],
});

import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

/** @type {import('tailwindcss').Config} */
const withMT = require("@material-tailwind/react/utils/withMT");

module.exports = withMT({
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
        "./node_modules/flowbite/**/*.js",
        "./node_modules/tw-elements/dist/js/**/*.js",
    ],

    theme: {
        colors: {
            primary: {
                100: "#7e58ee",
                200: "#CCBBFF",
                300: "#AE94FF",
                400: "#9A79FF",
                500: "#8C66FF",
                600: "#8259FF",
                700: "#794DFF",
                800: "#6E3FFF",
                900: "#6533FF",
            },
            background: "#072D7D",
            nav_background: "#1F2937",
            card_background: "#374151",
        },
        extend: {
            fontFamily: {
                sans: ["Figtree", ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms, require("flowbite/plugin")] [require("tw-elements/dist/plugin.cjs")],
});

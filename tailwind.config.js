/** @type {import('tailwindcss').Config} */
module.exports = {
    content: ["./src/**/*.{html,js}"],
    theme: {
        extend: {
            boxShadow: {
                'custom': '0px 25px 20px -20px rgb(0 0 0 / 5%)',
            },
        },
    },
    plugins: [],
}

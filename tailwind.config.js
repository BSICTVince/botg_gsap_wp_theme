/** Homepage styles only. Rebuild after changing classes: npm run build:css */
module.exports = {
	content: [ './header.php', './template-parts/sections/*.php', './assets/js/home.js' ],
	theme: { extend: { colors: { purple: '#4B196F', magenta: '#A80C7A', lilac: '#F4EEF8', gold: '#F5B301', ink: '#3A3B3D' } } },
};

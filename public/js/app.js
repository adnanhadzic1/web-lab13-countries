const form = document.querySelector('#search-form');
const input = document.querySelector('#country');
const status = document.querySelector('#status');
const results = document.querySelector('#results');
const button = form.querySelector('button');

function element(tag, text, className) {
    const node = document.createElement(tag);
    node.textContent = text;
    if (className) node.className = className;
    return node;
}

function countryCard(country) {
    const card = document.createElement('article');
    const flag = element('div', country.flag, 'flag');
    flag.setAttribute('aria-hidden', 'true');
    const details = document.createElement('div');
    details.append(element('h2', country.name));
    const list = document.createElement('dl');
    const fields = [
        ['Capital', country.capital],
        ['Population', country.population === null ? 'Unknown' : Number(country.population).toLocaleString('en-US')],
        ['Region', country.region]
    ];
    for (const [label, value] of fields) {
        const pair = document.createElement('div');
        pair.append(element('dt', label), element('dd', value));
        list.append(pair);
    }
    details.append(list);
    card.append(flag, details);
    return card;
}

async function searchCountries() {
    const name = input.value.trim();
    results.replaceChildren();
    if (!name) {
        status.textContent = 'Please enter a country name.';
        return;
    }
    button.disabled = true;
    status.textContent = 'Loading countries…';
    try {
        const response = await fetch('api/countries.php?' + new URLSearchParams({ name }));
        const data = await response.json();
        if (!response.ok) throw new Error(data.error || 'Unable to load countries.');
        for (const country of data.countries) results.append(countryCard(country));
        status.textContent = data.countries.length ? `${data.countries.length} result(s) found.` : 'No countries found.';
    } catch (error) {
        status.textContent = error.message || 'Unable to load countries.';
    } finally {
        button.disabled = false;
    }
}

form.addEventListener('submit', event => {
    event.preventDefault();
    searchCountries();
});
searchCountries();

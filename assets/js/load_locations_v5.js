// load_locations_v4.js
console.log("LocationLoader: Script loaded");

class LocationLoader {
    constructor(regionSelect, countrySelect, stateSelect, citySelect) {
        this.regionSelect = document.getElementById(regionSelect);
        this.countrySelect = document.getElementById(countrySelect);
        this.stateSelect = document.getElementById(stateSelect);
        this.citySelect = document.getElementById(citySelect);

        // ✅ Use root-relative path
        this.apiBase = '/trace/api/';

        // ✅ Ensure init is called only after class is fully parsed
        this.init();
    }

    // ✅ init() method
    init() {
        console.log("LocationLoader: Initializing...");
        this.loadRegions();

        // Attach event listeners
        this.regionSelect?.addEventListener('change', () => this.loadCountries());
        this.countrySelect?.addEventListener('change', () => this.loadStates());
        this.stateSelect?.addEventListener('change', () => this.loadCities());
    }

    // ✅ Load regions
    async loadRegions() {
        console.log("LocationLoader: Loading regions...");
        try {
            const res = await fetch(this.apiBase + 'get_regions.php');
            if (!res.ok) {
                console.error(`HTTP ${res.status}: ${res.statusText}`);
                return;
            }
            const regions = await res.json();
            console.log("Regions received:", regions);

            // Check for API error
            if (regions.error) {
                console.error("API Error:", regions.error);
                return;
            }

            this.populateSelect(this.regionSelect, regions, 'region_code', 'region_name');

            // Default to Asia (region_code = 3)
            if (this.regionSelect && Array.isArray(regions) && regions.some(r => r.region_code == "3")) {
                this.regionSelect.value = "3";
                this.loadCountries();
            }
        } catch (err) {
            console.error("Failed to load regions:", err);
        }
    }

    // ✅ Load countries by region
    async loadCountries() {
        const regionCode = this.regionSelect?.value;
        if (!regionCode) {
            console.log("No region selected");
            this.clearSelect(this.countrySelect);
            this.clearSelect(this.stateSelect);
            this.clearSelect(this.citySelect);
            return;
        }
        try {
            const res = await fetch(`${this.apiBase}get_countries.php?region_code=${regionCode}`);
            const countries = await res.json();
            this.populateSelect(this.countrySelect, countries, 'country_code', 'country_name');
            this.clearSelect(this.stateSelect);
            this.clearSelect(this.citySelect);
        } catch (err) {
            console.error("Failed to load countries:", err);
        }
    }

    // ✅ Load states by country
    async loadStates() {
        const countryCode = this.countrySelect?.value;
        if (!countryCode) {
            this.clearSelect(this.stateSelect);
            this.clearSelect(this.citySelect);
            return;
        }
        try {
            const res = await fetch(`${this.apiBase}get_states.php?country_code=${countryCode}`);
            const states = await res.json();
            this.populateSelect(this.stateSelect, states, 'state_code', 'state_name');
            this.clearSelect(this.citySelect);
        } catch (err) {
            console.error("Failed to load states:", err);
        }
    }

    // ✅ Load cities by state
    async loadCities() {
        const stateCode = this.stateSelect?.value;
        if (!stateCode) {
            this.clearSelect(this.citySelect);
            return;
        }
        try {
            const res = await fetch(`${this.apiBase}get_cities.php?state_code=${stateCode}`);
            const cities = await res.json();
            this.populateSelect(this.citySelect, cities, 'city_code', 'city_name');
        } catch (err) {
            console.error("Failed to load cities:", err);
        }
    }

    // ✅ Populate any select element
    populateSelect(select, data, valueKey, labelKey) {
        if (!select) return;
        this.clearSelect(select);
        const placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.textContent = `-- Select ${select.name || 'Option'} --`;
        select.appendChild(placeholder);

        if (Array.isArray(data)) {
            data.forEach(item => {
                const option = document.createElement('option');
                option.value = item[valueKey];
                option.textContent = item[labelKey];
                select.appendChild(option);
            });
        }
    }

    // ✅ Clear select options
    clearSelect(select) {
        if (select) {
            select.innerHTML = '';
            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = '-- Loading --';
            select.appendChild(placeholder);
        }
    }
}
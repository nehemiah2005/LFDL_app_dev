import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

window.adminDatePicker = function (initialDate) {
    const [initialYear, initialMonth] = initialDate.split('-').map(Number);

    return {
        date: initialDate,
        open: false,
        step: 'year',
        selectedYear: initialYear,
        selectedMonth: initialMonth,
        yearPage: Math.max(0, Math.floor((new Date().getFullYear() + 2 - initialYear) / 12)),
        months: [
            'January', 'February', 'March',
            'April', 'May', 'June',
            'July', 'August', 'September',
            'October', 'November', 'December'
        ],
        get years() {
            const newestYear = new Date().getFullYear() + 2 - (this.yearPage * 12);
            return Array.from({ length: 12 }, (_, index) => newestYear - index)
                .filter(year => year >= 1900);
        },
        get days() {
            return Array.from(
                { length: new Date(this.selectedYear, this.selectedMonth, 0).getDate() },
                (_, index) => index + 1
            );
        },
        get canGoEarlier() {
            return this.years.length > 0 && this.years[this.years.length - 1] > 1900;
        },
        get canGoLater() {
            return this.yearPage > 0;
        },
        get formattedDate() {
            return new Date(`${this.date}T00:00:00`).toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric'
            });
        },
        chooseYear(year) {
            this.selectedYear = year;
            this.step = 'month';
        },
        chooseMonth(month) {
            this.selectedMonth = month;
            this.step = 'day';
        },
        chooseDay(day) {
            const month = String(this.selectedMonth).padStart(2, '0');
            const date = String(day).padStart(2, '0');
            this.date = `${this.selectedYear}-${month}-${date}`;
            this.open = false;
        },
        back() {
            this.step = this.step === 'day' ? 'month' : 'year';
        }
    };
};

window.registrationAddressForm = function () {
    const apiBase = 'https://psgc.cloud/api/v2';

    return {
        regions: [],
        cities: [],
        barangays: [],
        regionCode: '',
        cityCode: '',
        barangayCode: '',
        loadingRegions: false,
        loadingCities: false,
        loadingBarangays: false,
        locationError: '',
        async loadInitialLocations() {
            const oldRegion = this.$el.dataset.oldRegion;
            const oldCity = this.$el.dataset.oldCity;
            const oldBarangay = this.$el.dataset.oldBarangay;

            await this.loadRegions();
            if (!oldRegion) {
                return;
            }

            this.regionCode = this.regions.find(region => region.name === oldRegion)?.code ?? '';
            if (!this.regionCode) {
                return;
            }

            await this.loadCities();
            this.cityCode = this.cities.find(city => city.name === oldCity)?.code ?? '';
            if (!this.cityCode) {
                return;
            }

            await this.loadBarangays();
            this.barangayCode = this.barangays.find(barangay =>
                barangay.name === oldBarangay
            )?.code ?? '';
        },
        get selectedRegionName() {
            return this.regions.find(region => region.code === this.regionCode)?.name ?? '';
        },
        get selectedCityName() {
            return this.cities.find(city => city.code === this.cityCode)?.name ?? '';
        },
        get selectedBarangayName() {
            return this.barangays.find(barangay => barangay.code === this.barangayCode)?.name ?? '';
        },
        async fetchOptions(url) {
            const response = await fetch(url);
            if (!response.ok) {
                throw new Error(`Location API returned ${response.status}.`);
            }

            const payload = await response.json();
            const options = Array.isArray(payload) ? payload : payload.data;
            if (!Array.isArray(options)) {
                throw new Error('Location API returned an unexpected response.');
            }

            return options;
        },
        async loadOptions(url, listName, loadingName) {
            this[loadingName] = true;
            this.locationError = '';

            try {
                const options = await this.fetchOptions(url);
                this[listName] = options;
                return options;
            } catch (error) {
                this[listName] = [];
                this.locationError = 'Unable to load location options. Please retry.';
                console.error('Unable to load Philippine location options.', error);
                return null;
            } finally {
                this[loadingName] = false;
            }
        },
        loadRegions() {
            return this.loadOptions(`${apiBase}/regions`, 'regions', 'loadingRegions');
        },
        loadCities() {
            this.cityCode = '';
            this.barangayCode = '';
            this.cities = [];
            this.barangays = [];

            if (!this.regionCode) {
                return Promise.resolve();
            }

            return this.loadOptions(
                `${apiBase}/regions/${encodeURIComponent(this.regionCode)}/cities-municipalities`,
                'cities',
                'loadingCities'
            ).then(() => {
                this.cities = this.cities.filter(city => city.type !== 'SubMun');
            });
        },
        async loadBarangays() {
            this.barangayCode = '';
            this.barangays = [];

            if (!this.cityCode) {
                return;
            }

            const options = await this.loadOptions(
                `${apiBase}/cities-municipalities/${encodeURIComponent(this.cityCode)}/barangays`,
                'barangays',
                'loadingBarangays'
            );

            if (!options || options.length) {
                return;
            }

            const city = this.cities.find(item => item.code === this.cityCode);
            this.loadingBarangays = true;
            try {
                if (city?.type === 'City') {
                    const subMunicipalities = await this.fetchOptions(
                        `${apiBase}/regions/${encodeURIComponent(this.regionCode)}/sub-municipalities`
                    );
                    const matchingSubMunicipalities = subMunicipalities.filter(item =>
                        item.code.startsWith(this.cityCode.slice(0, 6))
                    );
                    const barangayLists = await Promise.all(matchingSubMunicipalities.map(item =>
                        this.fetchOptions(
                            `${apiBase}/cities-municipalities/${encodeURIComponent(item.code)}/barangays`
                        )
                    ));

                    this.barangays = barangayLists.flat();
                }

                if (!this.barangays.length) {
                    this.locationError = 'No barangays are available for this city in the location service.';
                }
            } catch (error) {
                this.locationError = 'Unable to load location options. Please retry.';
                console.error('Unable to load Philippine barangays.', error);
            } finally {
                this.loadingBarangays = false;
            }
        },
        retryLocations() {
            if (!this.regions.length) {
                return this.loadRegions();
            }
            if (!this.cities.length) {
                return this.loadCities();
            }

            return this.loadBarangays();
        }
    };
};

Alpine.start();

function showForm(formId) {
    document.querySelectorAll(".form-box").forEach(form => form.classList.remove("active"));
    document.getElementById(formId).classList.add("active");
}

document.addEventListener('DOMContentLoaded', function () {
    const logoutForm = document.querySelector('form[action$="/logout"]');

    if (!logoutForm) {
        return;
    }

    const idleTimeout = 10 * 60 * 1000;
    let logoutTimer;

    function resetLogoutTimer() {
        window.clearTimeout(logoutTimer);
        logoutTimer = window.setTimeout(function () {
            logoutForm.submit();
        }, idleTimeout);
    }

    ['click', 'keydown', 'mousemove', 'scroll', 'touchstart'].forEach(function (eventName) {
        document.addEventListener(eventName, resetLogoutTimer, { passive: true });
    });

    resetLogoutTimer();
});

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.toggle-password').forEach(function (toggle) {
        const input = toggle.previousElementSibling;

        if (!input) {
            return;
        }

        toggle.addEventListener('click', function () {
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            toggle.setAttribute('aria-pressed', String(isHidden));

            const passwordLabel = input.id === 'password_confirmation'
                || input.id === 'confirm_password'
                || input.name === 'password_confirmation'
                ? 'confirm password'
                : 'password';

            toggle.setAttribute('aria-label', `${isHidden ? 'Hide' : 'Show'} ${passwordLabel}`);

            const openEye = toggle.querySelector('[data-eye-open]');
            const closedEye = toggle.querySelector('[data-eye-closed]');

            if (openEye && closedEye) {
                openEye.hidden = !isHidden;
                closedEye.hidden = isHidden;
            } else {
                toggle.textContent = isHidden ? 'Hide' : 'Show';
            }
        });
    });

    const password = document.getElementById('password');
    const checklist = document.querySelector('.password-requirements');
    const strengthIndicator = document.getElementById('password-strength');

    if (password && checklist) {
        const passwordRules = [
            { key: 'length', test: value => value.length >= 8 && value.length <= 16 },
            { key: 'uppercase', test: value => /[A-Z]/.test(value) },
            { key: 'lowercase', test: value => /[a-z]/.test(value) },
            { key: 'number', test: value => /\d/.test(value) },
            { key: 'special', test: value => /[^A-Za-z0-9\s]/.test(value) }
        ];

        function updatePasswordChecklist(value) {
            let passedCount = 0;

            passwordRules.forEach(rule => {
                const item = checklist.querySelector(`[data-rule="${rule.key}"]`);
                const passed = rule.test(value);

                passedCount += Number(passed);
                item.classList.toggle('text-green-400', passed);
                item.classList.toggle('text-lfdl-muted', !passed);
                item.querySelector('.status-icon').textContent = passed ? '\u2713' : '\u2715';
            });

            const strength = passedCount === passwordRules.length
                ? 'strong'
                : passedCount >= 3
                    ? 'average'
                    : 'weak';

            if (strengthIndicator) {
                strengthIndicator.dataset.strength = strength;
                strengthIndicator.querySelector('[data-strength-label]').textContent =
                    strength.charAt(0).toUpperCase() + strength.slice(1);
            }
        }

        password.addEventListener('input', function () {
            updatePasswordChecklist(password.value);
        });

        updatePasswordChecklist(password.value);
    }
});

document.addEventListener('DOMContentLoaded', function () {
    const toggleButton = document.getElementById('theme-toggle');
    const currentTheme = localStorage.getItem('theme');

    if (currentTheme === 'dark') {
        document.body.classList.add('dark-mode');
    }

    if (toggleButton) {
        toggleButton.addEventListener('click', function () {
            document.body.classList.toggle('dark-mode');
            localStorage.setItem(
                'theme',
                document.body.classList.contains('dark-mode') ? 'dark' : 'light'
            );
        });
    }
});

document.addEventListener('DOMContentLoaded', () => {
  const passwordField = document.getElementById('password');
    const confirmField = document.getElementById('password_confirmation')
        || document.getElementById('confirm_password');

    if (!passwordField || !confirmField) {
        return;
    }

    const registerForm = confirmField.closest('form');
    
    [passwordField, confirmField].forEach(field => {
    ['copy', 'paste', 'cut', 'contextmenu', 'drop'].forEach(eventName => {
        field.addEventListener(eventName, event => event.preventDefault());
    });
 });
  
  
  function checkMatch() {
    if (confirmField.value && confirmField.value !== passwordField.value) {
      confirmField.setCustomValidity("Passwords don't match");
    } else {
      confirmField.setCustomValidity('');
    }
  }

  passwordField.addEventListener('input', checkMatch);
  confirmField.addEventListener('input', checkMatch);

  
  registerForm.addEventListener('submit', (e) => {
    if (passwordField.value !== confirmField.value) {
      e.preventDefault();
      checkMatch();
      confirmField.reportValidity(); 
    }
  });
});

document.addEventListener('DOMContentLoaded', function () {
    const nameInput = document.getElementById('name');
    const nameError = document.getElementById('name-error');

    if (nameInput) {
        nameInput.addEventListener('input', function () {
            this.value = this.value.replace(/[^A-Za-z .-]/g, '');
            if (nameError) {
                nameError.textContent = '';
                nameError.hidden = true;
            }
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    const mobileInput = document.getElementById('mobile');
    const mobileError = document.getElementById('mobile-error');

    if (!mobileInput || !mobileError) {
        return;
    }

    function setMobileError(message) {
        mobileError.textContent = message;
        mobileError.hidden = !message;
        mobileInput.setCustomValidity(message);
    }

    function validateMobile() {
        let value = mobileInput.value
            .replace(/[^\d+]/g, '')
            .replace(/(?!^)\+/g, '');

        if (value.startsWith('+')) {
            value = value.slice(0, 13);
            mobileInput.maxLength = 13;
        } else if (value.startsWith('09')) {
            value = value.slice(0, 11);
            mobileInput.maxLength = 11;
        } else {
            mobileInput.maxLength = 13;
        }

        mobileInput.value = value;

        if (value === '') {
            setMobileError('');
        } else if (value.startsWith('+')) {
            setMobileError(/^\+63\d{10}$/.test(value)
                ? ''
                : 'Use +63 followed by 10 digits.');
        } else if (value.startsWith('09')) {
            setMobileError(/^09\d{9}$/.test(value)
                ? ''
                : 'Use 09 followed by 9 digits.');
        } else {
            setMobileError('Mobile number must start with +63 or 09.');
        }
    }

    mobileInput.addEventListener('input', validateMobile);
    mobileInput.addEventListener('blur', validateMobile);
});

// Error Message disappears.
document.addEventListener('DOMContentLoaded', function () {
    const errorMessage = document.querySelector('.error-message');

    if (errorMessage) {
        setTimeout(function () {
            errorMessage.style.display = 'none';
        }, 5000);
    }
});

//Date Picker for Birthday Input

document.addEventListener('DOMContentLoaded', function () {
    const birthdayInput = document.getElementById('birthday-picker');
    const tilesContainer = document.getElementById('birthday-tiles');
    const stepTitle = document.getElementById('birthday-step-title');
    const backButton = document.getElementById('birthday-back');
    const selectedText = document.getElementById('birthday-selected');
    const previousYearButton = document.getElementById('year-previous');
    const nextYearButton = document.getElementById('year-next');
    const pickerPanel = document.getElementById('birthday-picker-panel');

    const yearsPerPage = 12;
    let yearPage = 0;

    if (!birthdayInput || !tilesContainer) {
        return;
    }

    const today = new Date();
    const latestBirthYear = today.getFullYear() - 18;

    let selectedYear = null;
    let selectedMonth = null;
    let currentStep = 'year';
    let pickerOpen = false;

    function createTile(label, value, handler) {
        const button = document.createElement('button');

        button.type = 'button';
        button.className = 'birthday-tile';
        button.textContent = label;
        button.addEventListener('click', function () {
            handler(value);
        });

        tilesContainer.appendChild(button);
    }

    function showYears() {
        currentStep = 'year';
        tilesContainer.classList.remove('months-grid');
        stepTitle.textContent = 'Choose a year';
        backButton.hidden = true;
        previousYearButton.hidden = false;
        nextYearButton.hidden = false;
        tilesContainer.innerHTML = '';

        const oldestYear = latestBirthYear - 100;
        const newestYear = latestBirthYear;

        const firstYear = newestYear - yearPage * yearsPerPage;
        const lastYear = Math.max(
            oldestYear,
            firstYear - yearsPerPage + 1
        );

        for (let year = firstYear; year >= lastYear; year--) {
            createTile(year, year, function (value) {
                selectedYear = value;
                showMonths();
            });
        }

        previousYearButton.disabled = lastYear <= oldestYear;
        nextYearButton.disabled = yearPage <= 0;

        selectedText.textContent =
            `${lastYear} - ${firstYear}`;
    }

    function showMonths() {
        currentStep = 'month';
        tilesContainer.classList.add('months-grid');
        stepTitle.textContent = 'Choose a month';
        backButton.hidden = false;
        previousYearButton.hidden = true;
        nextYearButton.hidden = true;
        tilesContainer.innerHTML = '';

        const months = [
            'January', 'February', 'March',
            'April', 'May', 'June',
            'July', 'August', 'September',
            'October', 'November', 'December'
        ];

        months.forEach(function (month, index) {
            createTile(month, index + 1, function (value) {
                selectedMonth = value;
                showDays();
            });
        });

        selectedText.textContent = String(selectedYear);
    }

    function showDays() {
        currentStep = 'day';
        tilesContainer.classList.remove('months-grid');
        stepTitle.textContent = 'Choose a day';
        backButton.hidden = false;
        tilesContainer.innerHTML = '';

        const daysInMonth = new Date(
            selectedYear,
            selectedMonth,
            0
        ).getDate();

        for (let day = 1; day <= daysInMonth; day++) {
            createTile(day, day, function (value) {
                const month = String(selectedMonth).padStart(2, '0');
                const date = String(value).padStart(2, '0');

                birthdayInput.value =
                    `${selectedYear}-${month}-${date}`;

                closePicker();
            });
        }

        selectedText.textContent =
            `${selectedYear}-${String(selectedMonth).padStart(2, '0')}`;
    }

    function openPicker() {
        pickerOpen = true;
        if (pickerPanel) {
            pickerPanel.hidden = false;
        }
        tilesContainer.hidden = false;
        yearPage = 0;
        showYears();
    }

    function closePicker() {
        pickerOpen = false;
        if (pickerPanel) {
            pickerPanel.hidden = true;
        }
        tilesContainer.hidden = true;
        stepTitle.textContent = '';
        backButton.hidden = true;
        previousYearButton.hidden = true;
        nextYearButton.hidden = true;
        selectedText.textContent = birthdayInput.value || 'Select your birth date';
    }

    //The initial state of the date picker doesn't show any tiles
    tilesContainer.hidden = true;
    tilesContainer.innerHTML = '';
    stepTitle.textContent = '';
    previousYearButton.hidden = true;
    nextYearButton.hidden = true;
    backButton.hidden = true;

    selectedText.textContent = birthdayInput.value || 'Select your birth date';
    selectedText.addEventListener('click', function () {
        if (!pickerOpen) {
            openPicker();
        }
    });

    backButton.addEventListener('click', function () {
        if (currentStep === 'day') {
            showMonths();
        } else if (currentStep === 'month') {
            yearPage = 0;
            showYears();
        }
    });

    // Left arrow for Older Years 
    previousYearButton.addEventListener('click', function () {
        const oldestYear = latestBirthYear - 100;
        const currentFirstYear = latestBirthYear - yearPage * yearsPerPage;

        if (currentFirstYear - yearsPerPage + 1 > oldestYear) {
            yearPage++;
            showYears();
        }
    });

    // Right arrow for Present Years
    nextYearButton.addEventListener('click', function () {
        if (yearPage > 0) {
            yearPage--;
            showYears();
        }
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const openButton = document.getElementById('open-privacy-policy');
    const closeButton = document.getElementById('close-privacy-policy');
    const agreeButton = document.getElementById('agree-privacy-policy');
    const modal = document.getElementById('privacy-modal');
    const policyContent = document.getElementById('privacy-policy-content');
    const privacyAgreement = document.getElementById('privacy-agreement');
    const verifyButton = document.getElementById('verify-account');

    if (
        !openButton ||
        !closeButton ||
        !agreeButton ||
        !modal ||
        !policyContent ||
        !privacyAgreement ||
        !verifyButton
    ) {
        return;
    }

    function updateAgreeButton() {
        const reachedBottom =
            policyContent.scrollTop + policyContent.clientHeight >=
            policyContent.scrollHeight - 5;

        agreeButton.disabled = !reachedBottom;
    }

    openButton.addEventListener('click', function () {
        modal.hidden = false;
        policyContent.scrollTop = 0;
        agreeButton.disabled = true;
    });

    closeButton.addEventListener('click', function () {
        modal.hidden = true;
    });

    policyContent.addEventListener('scroll', updateAgreeButton);

    agreeButton.addEventListener('click', function () {
        privacyAgreement.value = '1';
        verifyButton.disabled = false;
        openButton.textContent = 'Data Privacy Policy - Agreed';
        modal.hidden = true;
    });

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            modal.hidden = true;
        }
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const agreementDetails = document.getElementById('privacy-agreement-details');
    const policyContent = document.getElementById('privacy-policy-content');
    const agreementCheckbox = document.getElementById('privacy_agreement');

    if (!agreementDetails || !policyContent || !agreementCheckbox) {
        return;
    }

    let hasReadAgreement = agreementCheckbox.checked;
    agreementCheckbox.disabled = !hasReadAgreement;

    function unlockAgreementCheckboxAtEnd() {
        const reachedEnd =
            policyContent.scrollTop + policyContent.clientHeight >=
            policyContent.scrollHeight - 5;

        if (reachedEnd) {
            hasReadAgreement = true;
            agreementCheckbox.disabled = false;
        }
    }

    agreementDetails.addEventListener('toggle', function () {
        if (agreementDetails.open && !hasReadAgreement) {
            policyContent.scrollTop = 0;
            unlockAgreementCheckboxAtEnd();
        }
    });

    policyContent.addEventListener('scroll', unlockAgreementCheckboxAtEnd);
});


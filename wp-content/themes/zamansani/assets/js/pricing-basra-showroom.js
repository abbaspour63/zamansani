// document.addEventListener('DOMContentLoaded', function () {

//     const stand = document.querySelector('#zs-interactive-stand');

//     if (!stand) return;

//     const buttons = stand.querySelectorAll('.zs-level');

//     const selectedBox = document.getElementById('zs-selected-levels');
//     const monthlyTotal = document.getElementById('zs-monthly-total');
//     const contractTotal = document.getElementById('zs-contract-total');
//     const clearButton = document.getElementById('zs-clear-selection');

//     if (!selectedBox || !monthlyTotal || !contractTotal || !clearButton) {
//         console.error('ZamanSani Pricing: Required elements missing.');
//         return;
//     }

//     const selectedLevels = new Map();

//     function formatPrice(price) {
//         return Number(price).toLocaleString('en-US');
//     }

//     function renderSelection() {

//         selectedBox.innerHTML = '';

//         let total = 0;

//         if (selectedLevels.size === 0) {

//             const empty = document.createElement('p');

//             empty.className = 'rounded-xl bg-gray-50 p-4 text-sm text-gray-500';
//             empty.textContent = 'هنوز طبقه‌ای انتخاب نشده است.';

//             selectedBox.appendChild(empty);

//         }

//         selectedLevels.forEach(function (level, key) {

//             total += level.price;

//             const item = document.createElement('div');

//             item.className =
//                 'flex items-center justify-between gap-3 rounded-xl bg-gray-50 p-4';

//             const info = document.createElement('div');

//             info.className = 'flex flex-col gap-1';

//             const name = document.createElement('strong');

//             name.className = 'text-sm text-gray-700';
//             name.textContent = level.name;

//             const price = document.createElement('span');

//             price.className = 'text-xs text-gray-400';
//             price.textContent = '$' + formatPrice(level.price);

//             info.appendChild(name);
//             info.appendChild(price);

//             const remove = document.createElement('button');

//             remove.type = 'button';
//             remove.className =
//                 'rounded-lg bg-red-50 px-3 py-2 text-sm font-bold text-red-600 hover:bg-red-100';

//             remove.textContent = 'حذف';

//             remove.addEventListener('click', function () {

//                 selectedLevels.delete(key);

//                 const button = stand.querySelector(
//                     '[data-level-key="' + key + '"]'
//                 );

//                 if (button) {
//                     button.classList.remove('is-selected');
//                     button.setAttribute('aria-pressed', 'false');
//                 }

//                 renderSelection();

//             });

//             item.appendChild(info);
//             item.appendChild(remove);

//             selectedBox.appendChild(item);

//         });

//         monthlyTotal.textContent = formatPrice(total);

//         contractTotal.textContent = formatPrice(total * 3);

//     }

//     buttons.forEach(function (button, index) {

//         const key = String(index);

//         button.dataset.levelKey = key;

//         button.addEventListener('click', function () {

//             const name = button.dataset.name;
//             const price = Number(button.dataset.price);

//             if (!name || !Number.isFinite(price) || price < 0) {
//                 return;
//             }

//             if (selectedLevels.has(key)) {

//                 selectedLevels.delete(key);

//                 button.classList.remove('is-selected');

//                 button.setAttribute('aria-pressed', 'false');

//             } else {

//                 selectedLevels.set(key, {
//                     name: name,
//                     price: price
//                 });

//                 button.classList.add('is-selected');

//                 button.setAttribute('aria-pressed', 'true');

//             }

//             renderSelection();

//         });

//     });

//     clearButton.addEventListener('click', function () {

//         selectedLevels.clear();

//         buttons.forEach(function (button) {

//             button.classList.remove('is-selected');

//             button.setAttribute('aria-pressed', 'false');

//         });

//         renderSelection();

//     });

//     renderSelection();

//     console.log('ZamanSani 3D Pricing: Initialized successfully.');

// });


(function () {

    function initPricingStand() {

        const stand = document.querySelector('#zs-interactive-stand');

        if (!stand) {
            console.error('ZamanSani Pricing: Stand not found.');
            return;
        }

        // جلوگیری از اجرای چندباره
        if (stand.dataset.initialized === 'true') {
            return;
        }

        const buttons = stand.querySelectorAll('.zs-level');

        const selectedBox = document.getElementById('zs-selected-levels');
        const monthlyTotal = document.getElementById('zs-monthly-total');
        const contractTotal = document.getElementById('zs-contract-total');
        const clearButton = document.getElementById('zs-clear-selection');

        if (!buttons.length || !selectedBox || !monthlyTotal ||
            !contractTotal || !clearButton) {

            console.error('ZamanSani Pricing: Required elements missing.', {
                buttons: buttons.length,
                selectedBox,
                monthlyTotal,
                contractTotal,
                clearButton
            });

            return;
        }

        stand.dataset.initialized = 'true';

        const selectedLevels = new Map();

        function formatPrice(price) {
            return Number(price).toLocaleString('en-US');
        }

        function renderSelection() {

            selectedBox.innerHTML = '';

            let total = 0;

            if (selectedLevels.size === 0) {

                const empty = document.createElement('p');

                empty.className =
                    'rounded-xl bg-gray-50 p-4 text-sm text-gray-500';

                empty.textContent = 'هنوز طبقه‌ای انتخاب نشده است.';

                selectedBox.appendChild(empty);
            }

            selectedLevels.forEach(function (level, key) {

                total += level.price;

                const item = document.createElement('div');

                item.className =
                    'flex items-center justify-between gap-3 rounded-xl bg-gray-50 p-4';

                const info = document.createElement('div');

                info.className = 'flex flex-col gap-1';

                const name = document.createElement('strong');

                name.className = 'text-sm text-gray-700';
                name.textContent = level.name;

                const price = document.createElement('span');

                price.className = 'text-xs text-gray-400';
                price.textContent = '$' + formatPrice(level.price);

                info.append(name, price);

                const remove = document.createElement('button');

                remove.type = 'button';

                remove.className =
                    'rounded-lg bg-red-50 px-3 py-2 text-sm font-bold text-red-600 hover:bg-red-100';

                remove.textContent = 'حذف';

                remove.addEventListener('click', function () {

                    selectedLevels.delete(key);

                    const button = stand.querySelector(
                        '[data-level-key="' + key + '"]'
                    );

                    if (button) {
                        button.classList.remove('is-selected');
                        button.setAttribute('aria-pressed', 'false');
                    }

                    renderSelection();

                });

                item.append(info, remove);

                selectedBox.appendChild(item);

            });

            monthlyTotal.textContent = formatPrice(total);

            contractTotal.textContent = formatPrice(total * 3);

        }

        buttons.forEach(function (button, index) {

            const key = String(index);

            button.dataset.levelKey = key;

            button.setAttribute('aria-pressed', 'false');

            button.addEventListener('click', function (event) {

                event.preventDefault();

                const name = button.dataset.name;
                const price = Number(button.dataset.price);

                if (!name || !Number.isFinite(price) || price < 0) {
                    console.error('Invalid level data:', button);
                    return;
                }

                if (selectedLevels.has(key)) {

                    selectedLevels.delete(key);

                    button.classList.remove('is-selected');
                    button.setAttribute('aria-pressed', 'false');

                } else {

                    selectedLevels.set(key, {
                        name: name,
                        price: price
                    });

                    button.classList.add('is-selected');
                    button.setAttribute('aria-pressed', 'true');

                }

                renderSelection();

                console.log('Selected levels:', selectedLevels.size);

            });

        });

        clearButton.addEventListener('click', function () {

            selectedLevels.clear();

            buttons.forEach(function (button) {

                button.classList.remove('is-selected');

                button.setAttribute('aria-pressed', 'false');

            });

            renderSelection();

        });

        renderSelection();

        console.log(
            'ZamanSani 3D Pricing: Initialized successfully.',
            buttons.length,
            'levels found.'
        );

    }

    // اجرای صحیح چه قبل و چه بعد از بارگذاری DOM
    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initPricingStand,
            { once: true }
        );

    } else {

        initPricingStand();

    }

})();

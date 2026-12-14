document.querySelectorAll('.quantity input').forEach(input => {
    const navDiv = document.createElement('div');
    navDiv.className = 'quantity-nav';
    navDiv.innerHTML = '<div class="quantity-button quantity-up">+</div><div class="quantity-button quantity-down">-</div>';
    input.parentNode.insertBefore(navDiv, input.nextSibling);
});

document.querySelectorAll('.quantity').forEach(spinner => {
    const input = spinner.querySelector('input[type="number"]');
    const btnUp = spinner.querySelector('.quantity-up');
    const btnDown = spinner.querySelector('.quantity-down');
    const min = parseFloat(input.getAttribute('min')) || 0;
    const max = parseFloat(input.getAttribute('max')) || Infinity;

    btnUp.addEventListener('click', () => {
        let oldValue = parseFloat(input.value) || 0;
        let newVal = oldValue >= max ? oldValue : oldValue + 1;
        input.value = newVal;
        input.dispatchEvent(new Event('change'));
    });

    btnDown.addEventListener('click', () => {
        let oldValue = parseFloat(input.value) || 0;
        let newVal = oldValue <= min ? oldValue : oldValue - 1;
        input.value = newVal;
        input.dispatchEvent(new Event('change'));
    });
});
var i = 0;

function duplicate() {
    const container = document.getElementById('fields-container');

    // 2. Взимаме първия блок (шаблона), който да клонираме
    const firstRow = container.querySelector('.term-row');

    // 3. Клонираме го с всички вътрешни елементи (true)
    const clone = firstRow.cloneNode(true);

    // 4. Изчистваме стойностите (текста) в новите полета, за да не се дублира написаното
    const inputs = clone.querySelectorAll('input, textarea');
    inputs.forEach(input => {
        input.value = '';
    });

    // 5. Добавяме новоклонирания блок в края на контейнера
    container.appendChild(clone);
}
function changeColorByClick(element) {
    const radio = element.querySelector('input[type="radio"]');

    if (!radio) return;

    // Намираме всички radio бутони за същия въпрос
    const radios = document.querySelectorAll(
        'input[type="radio"][name="' + radio.name + '"]'
    );

    // Връщаме всички опции на бял фон
    radios.forEach(function (item) {
        const option = item.closest('.answer-option');

        if (option) {
            option.style.setProperty(
                'background-color',
                'white',
                'important'
            );
        }
    });

    // Оцветяваме избраната опция
    element.style.setProperty(
        'background-color',
        'lightblue',
        'important'
    );

    // Маркираме radio бутона
    radio.checked = true;
}
function previewImage(event) {
    const file = event.target.files[0];
    if (file) {
        // Създаваме временен URL адрес за избрания файл от компютъра
        const imageUrl = URL.createObjectURL(file);

        // Намираме нашия input за изображение и сменяме src атрибута му с новия линк
        const profileImg = document.getElementById('imageprofill');
        profileImg.src = imageUrl;
    }
}

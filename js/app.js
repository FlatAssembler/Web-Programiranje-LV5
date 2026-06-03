document.addEventListener('DOMContentLoaded', function () {

    const reziser = document.getElementById('reziser');
    const zemlja = document.getElementById('zemlja');

    const noviReziserDiv =
        document.getElementById('noviReziserDiv');

    const novaZemljaDiv =
        document.getElementById('novaZemljaDiv');

    if(reziser)
    {
        reziser.addEventListener('change', function(){

            noviReziserDiv.style.display =
                this.value === 'novo'
                ? 'block'
                : 'none';

        });
    }

    if(zemlja)
    {
        zemlja.addEventListener('change', function(){

            novaZemljaDiv.style.display =
                this.value === 'novo'
                ? 'block'
                : 'none';

        });
    }

});

function potvrdiDodavanje(ocjena)
{
    if(parseFloat(ocjena) <= 5)
    {
        return confirm(
            "Film ima nisku prosječnu ocjenu (" +
            ocjena +
            ").\n\nJeste li sigurni da ga želite dodati u svoju videoteku?"
        );
    }

    return true;
}
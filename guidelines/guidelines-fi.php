<?php
/*
 * DO NOT EDIT ANY CODE WITHIN <?php ?> <?= ?> TAGS
 * YOU CAN TRANSLATE THEM IN MESSAGE FILES
 */
use yii\helpers\Url;

$this->context->layout = 'focus';

$this->title = Yii::t('app', 'Guidelines');
?>
<h1>
    <?= $this->title ?>
</h1>
<p class="has-text-right is-italic">
    Viimeksi muokattu: 2020-04-10
</p>
<p>
    Turvallisen yhteisön ylläpitämiseksi on olemassa joitakin ohjeita, joita sinun on noudatettava <br>
    Käyttämällä DISBOARDia hyväksyt seuraavat ohjeet:
</p>
<ul>
    <li>
        Kirosanojen, likaisten sanojen tai NSFW-sisällön (seksuaalinen sisältö) käyttö harkintamme mukaan palvelimen metatiedoissa (otsikko, kuvaus ja kuva), arvostelussa tai muussa sisällössä, jonka muut käyttäjät voivat nähdä DISBOARDissa, ei ole sallittua. Tämä johtaa sisällön poistamiseen, mutta voit kuitenkin lähettää sisällön uudelleen asianmukaisella kielellä.
    </li>
    <li>
        Et saa rikkoa asuinmaasi lakeja tai määräyksiä tai edistää niiden rikkomista.
    </li>
    <li>
        Palvelimia, jotka rikkovat <a href="https://discordapp.com/guidelines" target="_blank">Discordin yhteisön ohjeita</a>, ei sallita.
    </li>
    <li>
        Bottien tai muiden skriptien käyttö DISBOARDin automaattisten toimintojen suorittamiseen, kuten palvelimen nostattaminen ("auto-bump"), ei ole sallittua. Nostatus, arvostelujen luominen jne. on tehtävä manuaalisesti.
    </li>
    <li>
        Et saa listata palvelimia, joiden ainoana tarkoituksena on ohjata tai mainostaa muita palvelimia tai joilla ei ole sisältöä (harkintamme mukaan).
    </li>
    <li>
        Et saa palkita tai pakottaa käyttäjiä tekemään toimintoja DISBOARDissa. Et esimerkiksi saa palkita käyttäjiäsi siitä, että he kirjoittavat hyvän arvostelun palvelimesta, tai pakottaa heitä nostattamaan palvelinta.
    </li>
    <li>
        Et voi luoda useita Discord-tilejä useiden arvostelujen lähettämistä varten. Lähetä vain 1 arvostelu per henkilö.
    </li>
    <li>
        Kaikki palvelimet, jotka perustuvat pääasiassa NSFW:hen (seksuaalinen sisältö harkintamme mukaan), on merkittävä ”NSFW” DISBOARDiin.
    </li>
</ul>

<p>
    Katso myös <a href="<?= Url::to(['/site/tos']) ?>"><?= Yii::t('app', 'Term of Services'); ?></a>
</p>

<?php
use App\Core\Auth;
?>
<p class="lead mb-4">Dzień dobry, <?= e(explode(' ', Auth::user()['imie_nazwisko'])[0]) ?>! Co chcesz dziś zmienić na stronie?</p>

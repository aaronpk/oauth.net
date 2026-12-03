<?php
$page_title = "OAuth Games";
$page_section = "games";
$page_secondary = "";
$page_meta_description = "Games for practicing OAuth: run a token factory, work the window at the Ministry of Delegated Access, or play Cards Against Identity.";

require('../../includes/_header.php');
?>

  <div class="container">

    <h2>OAuth Games</h2>

    <p>Practice what you've learned about OAuth by playing it: run an authorization server that the attackers are trying to get tokens out of, or sit at the window and inspect every request. Then take it to the table with a deck of cards.</p>

    <div class="grid games-grid">
      <div class="audience-card">
        <h5><a href="https://oauth.school/games/mint-condition/">Mint Condition</a></h5>
        <p>A factory automation game. The factory is an authorization server and its product is tokens: lay belts and machines that check client credentials, redirect URIs and PKCE, and keep the attackers' requests from leaving the line with a token.</p>
        <p><a href="https://oauth.school/games/mint-condition/">Play &rarr;</a></p>
      </div>
      <div class="audience-card">
        <h5><a href="https://oauth.school/games/ministry/">The Ministry of Delegated Access</a></h5>
        <p>Take your seat at the Ministry's window. Inspect each authorization request against the rulebook and the client registry, approve or refuse it, and send codes down the back channel to be exchanged for access tokens.</p>
        <p><a href="https://oauth.school/games/ministry/">Play &rarr;</a></p>
      </div>
      <div class="audience-card">
        <h5><a href="https://bspk.io/games/cards/">Cards Against Identity</a></h5>
        <p>An unofficial expansion pack for Cards Against Humanity and similar party games, full of internet identity jokes your normal friends probably won't understand. Buy a printed deck, or download the cards and print your own.</p>
        <p><a href="https://bspk.io/games/cards/">Get the cards &rarr;</a></p>
      </div>
      <div class="audience-card">
        <h5>The OAuth Card Game</h5>
        <p>A card game about OAuth, to play around a table.</p>
        <p style="color: var(--color-text-muted)">Coming soon</p>
      </div>
    </div>

    <p>Want to try the flows by hand? <a href="https://oauth.school/">OAuth School</a> has hands-on exercises with your own practice authorization server.</p>

  </div>

<?php require('../../includes/_footer.php'); ?>

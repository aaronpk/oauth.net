<?php
$page_title = "OAuth Transaction Tokens";
$page_section = "";
$page_secondary = "";
$page_meta_description = "OAuth Transaction Tokens";
require('../../../includes/_header.php');
?>
<div class="container">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/2/">OAuth 2.0</a></li>
      <li class="breadcrumb-item active">Transaction Tokens</li>
    </ol>
  </nav>
  <div>

    <h2>OAuth Transaction Tokens</h2>

    <p><a href="https://datatracker.ietf.org/doc/draft-ietf-oauth-transaction-tokens/" class="rfc">datatracker.ietf.org/doc/draft-ietf-oauth-transaction-tokens</a></p>

    <p><a href="https://datatracker.ietf.org/doc/draft-ietf-oauth-transaction-tokens/">Transaction Tokens</a> (Txn-Tokens) are short-lived signed JWTs that carry the identity of the user or workload behind a request, and the context it was made in, through the services that handle it inside one trust domain. A Transaction Token Service issues them in exchange for the external access token, using <a href="/2/token-exchange/">Token Exchange</a>, so the access token itself does not travel past the edge.</p>


    <h3>Implementations</h3>

    <ul class="implementations">
      <li><a href="https://github.com/authgent/authgent">authgent</a></li>
      <li><a href="https://github.com/CarrettiPro/keycloak-tts">keycloak-tts</a></li>
      <li><a href="https://github.com/aramase/kontxt">kontxt</a></li>
      <li><a href="https://tokenetes.io/">Tokenetes</a></li>
      <li><a href="https://github.com/dyokto/visado">visado</a></li>
    </ul>

  </div>
</div>

<?php require('../../../includes/_footer.php'); ?>

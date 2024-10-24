<?php
    require_once("action/GameAction.php");

    $action = new GameAction();
    $data = $action->execute();

    require_once("partial/header.php");
?>

<script src="js/game.js"></script>


<div id=field>
    <div id=ennemy-HUD> 

        <!-- <div id=ennemy-hand></div> -->

        <div class=info>
            <div class=name></div>
            <div class=classe></div>
        </div>

        <div class=hpAndMan>
            <div class=hp></div>
            <div class=mana></div>
        </div>

        <div id=ennemy-nbr-carte></div>

        <div id=ennemy-message></div>
    </div>

    <div id=battle>
        <div id=ennemy-board></div>
        <div id=myBoard></div>

    </div>

    <div id=myInfo>

        <div class=info>
            <div class=name></div>
            <div class=classe></div>
        </div>

        <div class=myHand>

        </div>

        <div id="info-right">
            <div class=hpAndMan>
                <div class=hp></div>
                <div class=mana></div>
            </div>

            <div id=nbrCarte></div>

        </div>

        <div id=message></div>

    </div>


    <div id="Turn"></div>

</div>

<?php
    require_once("partial/footer.php");
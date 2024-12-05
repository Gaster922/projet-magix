<?php
    require_once("action/GameAction.php");

    $action = new GameAction();
    $data = $action->execute();

    require_once("partial/header.php");
?>

<script src="js/game.js"></script>

<!-- <div class="loading-screen"></div> -->

<div class="loading-screen">
		<img src="./images/loading/loading.png" alt="">
</div>

<audio id="fightMusic" loop muted>
    <source src="./musique/fight/musique-1.mp3" type="audio/mpeg">
    Votre navigateur ne supporte pas l'élément audio.
</audio>

<div id=field>

    <div id=ennemy-HUD> 

        <!-- <div id=ennemy-hand></div> -->

        <div class="info">

            <div class="nameAndClass">
                <div class="profile-img"></div>

                <div class=name>
                    <p> <?php echo $_SESSION["username"] ?> </p>
                </div>

                <div class=classe></div>
            </div>

            <div class="hpAndMana">
                    <div class="bar-container">

                        <div class="bar-hp-contain">
                            <div class="bar-hp"></div>
                        </div>

                        <div class="point-hp"></div>

                    </div>

                    <div class="bar-container">

                        <div class="bar-mana-contain">
                            <div class="bar-mana"></div>
                        </div>

                        <div class="point-mana"></div>

                </div>
            </div>

            <div id=ennemy-nbr-carte></div>

            <div id=ennemy-message></div>

        </div>
    </div>

    <div id=battle>
        <div id=ennemy-board></div>
        <div id=myBoard></div>

    </div>

    <div id="popup-message"></div>
    

    <div id="myInfo">

        <div class=info>
            <div class="nameAndClass">
                <div class="profile-img"></div>

                <div class=name>
                    <p> <?php echo $_SESSION["username"] ?> <!--localStorage.getItem('username'); --> </p> 
                </div>

                <div class=classe></div>
            </div>
            

            <div class="hpAndMana">

                <div class="bar-container">

                    <div class="bar-hp-contain">
                        <div class="bar-hp"></div>
                    </div>
                    
                    <div class="point-hp"></div>

                </div>

                <div class="bar-container">

                    <div class="bar-mana-contain">
                        <div class="bar-mana"></div>
                    </div>

                    <div class="point-mana"></div>

                </div>
            </div>

            <div class=myHand>
            </div>

            <div id="info-right">

                <div id="Turn"></div>

            
                <!-- <div id="next-turn">Finir le tour</div> -->
                <div id="next-turn">
                    <p>Finir le tour</p>
                </div>
                <!-- <div id="surrender">Abandonner</div> -->
                <div id="surrender">
                    <p>Abandonner</p>
                </div>
                <!-- <div id="power">Hero Power</div> -->
                <div id="power">
                    <p>Hero Power</p>
                </div>

            </div>

            <!-- <div id=message></div> -->
        </div>
    </div>




</div>

<?php
    require_once("partial/footer.php");
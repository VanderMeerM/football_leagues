<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teams</title>  
    <link rel="shortcut icon" href="https://www.api-football.com/public/img/favicon.ico">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.3/themes/smoothness/jquery-ui.css"> 
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
   <script src="https://code.jquery.com/ui/1.13.3/jquery-ui.js"></script>
   <link rel="stylesheet" type="text/css" href="../assets/teams.css" />   
  
</head>
<body>

<script>

// Direct pagina laden bij aanklikken tabblad in browser.. 

document.addEventListener("visibilitychange", function() {
    if (!document.hidden){
       window.location.reload();
    }
});
</script>

<?php 

include('../assets/getTZ.php');
include('../assets/variables.php');


if (!$_POST['country_code']) {
  $_POST['country_code'] = 'Netherlands';
}

$array_leagues_sep = [];
$array_leagues_to_selected_country = $array_leagues_countries[$_POST['country_code']];

foreach($array_leagues_to_selected_country as $key=>$value) {
  array_push($array_leagues_sep, $value);
};

$all_matches_leagues = [];
$array_leagues_found_matches = [];

$array_of_leagues = array_merge($array_leagues_sep, $array_intern_leagues); 


if (date('m') >= 1 && date('m') < 8) {
$current_season = date('Y')-1;
}
else {
$current_season = date('Y');

}

setcookie('teams_team_selection', $_POST['team_code'], time() + 3600, '/', '', true); 


$allseasons = [];

if ($_POST['team_code']) { 
  $team_id = $_POST['team_code']; 
  } else if (
    $_COOKIE['teams_team_selection'])  
    {
  $team_id = $_COOKIE['teams_team_selection'];
  } else {
  $team_id = 194;
}

if ($_POST['season_selection']) {
  $season = $_POST['season_selection'];
  setcookie('teams_season_selection', $_POST['season_selection'], time() + 3600, '/', '', true);
 
} else if (
 $_COOKIE['teams_season_selection'])
 {
  $season = $_COOKIE['teams_season_selection'];
 } else {
  $season = $current_season;
 };

require('../assets/api.php');

include('../assets/variables.php');

include('../assets/translations.php');

echo '<div id="top"></div>';

/*
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ERROR);
*/

for ($i=0; $i < sizeof($array_of_leagues); $i++) {

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://v3.football.api-sports.io/fixtures?team='. $team_id . '&league=' . $array_of_leagues[$i] . '&season='. $season,
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'GET',
  CURLOPT_HTTPHEADER => array(
    'x-rapidapi-key: ' . $api_key .'',
    'x-rapidapi-host: v3.football.api-sports.io',
    
  ),
));


$response = curl_exec($curl);

$response= json_decode($response, true);

if ($response['results'] > 0) {

array_push($all_matches_leagues, $response);
}}

$selected_team_team = $all_matches_leagues[0]['parameters']['team'];
$selected_leage_team = $all_matches_leagues[0]['parameters']['league'];
$selected_season_team = $all_matches_leagues[0]['parameters']['season']; 

// Gevonden wedstrijden in de competities chronologisch sorteren...

$matches_leagues_ts = [];
$matches_in_one_array = [];

for ($n=0; $n < sizeof($all_matches_leagues); $n++) {

 for ($i = 0; $i < $all_matches_leagues[$n]['results']; $i++) {

  array_push($matches_in_one_array, $all_matches_leagues[$n]['response'][$i]);
 } 
}


for ($i=0; $i < sizeof($matches_in_one_array); $i++) {

    array_push($matches_leagues_ts, $matches_in_one_array[$i]['fixture']['timestamp']); 
   
  }
 
asort($matches_leagues_ts);
 
$matches_leagues_ts_keys = array_keys($matches_leagues_ts); 

for ($i=0; $i < sizeof($matches_leagues_ts_keys); $i++) {
  
  $all_matches_leagues_sorted[] = $matches_in_one_array[$matches_leagues_ts_keys[$i]];
}

$all_matches_leagues = $all_matches_leagues_sorted; 


// Competities bepalen.. 

for ($i=0; $i < sizeof($all_matches_leagues); $i++) {

  array_push ($array_leagues_found_matches, 
  ($all_matches_leagues[$i]['league']['id'].'-'.$all_matches_leagues[$i]['league']['name']));
  }

$array_leagues_found_matches = array_unique($array_leagues_found_matches, SORT_REGULAR);

$array_leagues_found_matches = array_values(array_unique($array_leagues_found_matches));


// Bepalen van competitie bij 1 wedstrijd (belangrijk voor niet tonen menu Stand bij bekerwedstrijden)

if ($_GET['id']) {
  for ($i=0; $i < sizeof($all_matches_leagues); $i++) {
    if ($all_matches_leagues[$i]['fixture']['id'] == $_GET['id']) {
     $league_to_fixture = $all_matches_leagues[$i]['league']['id'];
     $country_to_match = $all_matches_leagues[$i]['league']['country'];
    };
  }
}

include('../assets/teams_header.php');


// Indien meer dan 1 verschillende competities, deze in checkboxes weergeven.. 

if (sizeof($array_leagues_found_matches) > 1) {

echo '<div class="container_checkbox_leagues">';

for ($i=0; $i < sizeof($array_leagues_found_matches); $i++) { 
  $league_id = explode('-', $array_leagues_found_matches[$i])[0]; 
  
  $league_name = explode('-', $array_leagues_found_matches[$i])[1];

  echo '
  <input checked onclick="filterMatches('.$league_id.');" type="checkbox" value="'. $league_id .'"> ' .$league_name . ''; 

}

echo '</div>
 <div id="container_matches">';
}


// Toon wedstrijden...

$prevent_loop = false;

$numGames = sizeof($all_matches_leagues);

if ($numGames > 0 ) {

  for ($i = 0; $i < $numGames; $i++) {

  if (!$prevent_loop) {

  $homeTeam = $all_matches_leagues[$i]['teams']['home']['name'];
  $awayTeam = $all_matches_leagues[$i]['teams']['away']['name'];
  $matchId = $all_matches_leagues[$i]['fixture']['id'];
  $matchStatus = $all_matches_leagues[$i]['fixture']['status']['short'];
  $date = date('d-m-Y', $all_matches_leagues[$i]['fixture']['timestamp']);
  $elapsed = $all_matches_leagues[$i]['fixture']['status']['elapsed'] + $all_matches_leagues[$i]['fixture']['status']['extra'];

    
 if ((!$_GET['id']) || ($_GET['id'] && $_GET['id'] == $matchId)) {

  
    if (strtotime('today') <= strtotime($date)) {

    echo '<div id="focus"></div>';
}

echo '
 <div id="match_block_'.$all_matches_leagues[$i]['league']['id'].'" class="main_container extra_padding" '. ($_GET['id'] ? 'style="display:flex"' : null) . '>'; 

  if (date('d-m-Y') === $date) {

   echo '<div class="main_container background_today_match extra_padding" ' . ($_GET['id'] ? 'style="display:flex"' : null) . '>';
   }
  
else { 

 echo '<div class="main_container extra_padding" '. ($_GET['id'] ? 'style="display:flex"' : null) . '>'; 
}

  if (!$_GET['id']) {
 
    echo '
    <form action="./?id=' . $matchId . '" method="post">
    <input type="hidden" id="country_code" name="country_code" value= "'. $all_matches_leagues[$i]['league']['country'] .'"> 
    <button type="submit" name="send_team"> 
    <a '. (date('d-m-Y') === $date ? ' style="background-color: ' . $backgr_today_match : null) . '">
    </form>';
  }

echo'
  <div class="country_container' . (date('d-m-Y') === $date ? ' black_color' : ' white_color') . '">

 <div class="flag_container' . (date('d-m-Y') === $date ? ' black_color' : ' white_color') . '">
  <img src="'. $all_matches_leagues[$i]['teams']['home']['logo'] . '"/></div>
   <p>
       ' . (array_key_exists($homeTeam, $array_countries) ? $array_countries[$homeTeam] : $homeTeam). ' 

     </div>
          <div class="stscore_container ' . (date('d-m-Y') === $date ? ' black_color' : ' white_color') . '">';

        if (!$_GET['id'])  {

        echo '<img class="white_background" id="league_logo_club" src="'. $all_matches_leagues[$i]['league']['logo'] . '" id="img_logo_day"><br>';

        }
         
      if (!array_key_exists($matchStatus, $status)) {

         if ($_GET['id']) { echo $all_matches_leagues[$i]['fixture']['venue']['name'] . '<br>'; }

         if (!$_GET['id'])  { echo $all_matches_leagues[$i]['fixture']['venue']['city'] . '<br>'; } 

         echo date('d-m-Y H:i', $all_matches_leagues[$i]['fixture']['timestamp'])  . '<br>'; 
      
      }

           if (array_key_exists($matchStatus, $status_cancel)) {
          echo '<div class="font_status_match red">' . $status_cancel[$matchStatus] . '</div>';
         }
         else {

         echo '         
         <div class="font_status_match red">'. (array_key_exists($matchStatus, $status)? 
          $elapsed .'"' .  '<br>'.$status[$matchStatus] : null) . 

          '</div>'; 

         }

          if ($matchStatus === 'PEN') {
            if ($all_matches_leagues[$i]['teams']['home']['winner']) { 
                echo '<div>'. $homeTeam . ' w.n.s. </div>'; 
                }
                else {
                   echo '<div>'. $awayTeam . ' w.n.s.</div>'; 
                }
                 echo '(' . $all_matches_leagues[$i]['score']['penalty']['home']. ' - 
                ' .$all_matches_leagues[$i]['score']['penalty']['away'] . ')';
          }
                
                    
     echo
         '<div '. (array_key_exists($matchStatus, $status)? 'class="font_status_match red">' 
         . $status_live[$matchStatus] : 'class="black_color"') . 
         '<br>
         <div class="score" ' . (!array_key_exists($matchStatus, $status)? 'style="padding-top: 10%"' :null) . '>'
         . '<div class="score_home ' . (!is_null($all_matches_leagues[$i]['goals']['home']) ? 'pd_score' : null) . '
          '. (array_key_exists($matchStatus, $status)? 'height_live_score_small_screens' :null) .'">' 

        . $all_matches_leagues[$i]['goals']['home'] . '</div>' . 
        
        '<div class="vs '. (date('d-m-Y') === $date ? 'black_color' : 'white_color') . '"> - ' . '</div>' .   
        
         '<div class="score_away '. (!is_null($all_matches_leagues[$i]['goals']['away']) ? 'pd_score' : null) . '
         '. (array_key_exists($matchStatus, $status)? 'height_live_score_small_screens' :null) .'">' 
         . $all_matches_leagues[$i]['goals']['away'] . '</div>
          
        </div>
        </div>';


        if ($_GET['id']) { 

          echo '<p><div class="stscore_ref">
            <img id="ref" src="../img/ref.png">' . '<br> ' . explode(',', $all_matches_leagues[$i]['fixture']['referee'])[0] . 
           '<br>'; 

            }

         if (
          in_array($matchStatus, $status_show_halftime)
           && 
            (
             ($all_matches_leagues[$i]['score']['fulltime']['home'])  + 
             ($all_matches_leagues[$i]['score']['fulltime']['away'] > 0)
            ) 
          )  { 
          echo '<div><p>Rust: '. $all_matches_leagues[$i]['score']['halftime']['home']. ' - '. $all_matches_leagues[$i]['score']['halftime']['away'] .'</div>';

           }

      
        if ($_GET['id']) {
          echo '</div>';
        }

  echo '
  </div>';
  
     if ($_GET['id']) {
          echo '</div>';
        }
   
echo '
<div class="country_container' . (date('d-m-Y') === $date ? ' black_color' : ' white_color') . '">
  <div class="flag_container' . (date('d-m-Y') === $date ? ' black_color' : ' white_color') .'">
   <img src="'. $all_matches_leagues[$i]['teams']['away']['logo'] . '"/></div>
   <p>
      ' . (array_key_exists($awayTeam, $array_countries) ? $array_countries[$awayTeam] : $awayTeam). ' 

   </div>
   </div>';

   if (!$_GET['id']) {
    echo '</a>';
   }

   // Bij live wedstrijden elke minuut pagina herladen om status te checken..

  if (array_key_exists($matchStatus, $status_live)) {
          ?>
          <script>
      setTimeout(() => {
       window.location.href = window.location;
    }, 60 * 1000);
          </script>

  <?php 
  };
      

   // Scoreverloop en opstellingen ophalen (alleen op afzonderlijke wedstrijdpagina)...

   echo '
   <div class="events_main_container">';

   if ($_GET['id']) {
   include ('../assets/events.php');

 // if ($matchStatus === 'FT' || $matchStatus === 'PEN') {

  include('../assets/statistics.php');

   include ('../assets/lineup.php');
   }      
   
   echo '</div>';
   
  }}
  }}
  
    echo '</div>
    <div class="white_background" style="padding: 0" id="arrow_up">↑</div>';

?>

<script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.1/dist/flowbite.min.js"></script>

<script defer>
 document.getElementById('arrow_up').addEventListener('click', () => {

 document.getElementById('top').scrollIntoView({behavior: 'smooth'});
  
});

</script>

<?php

if ($_POST['no_scroll'] != 'yes') {

?> 
<script>
  if (document.getElementById('focus') !=null) {
document.getElementById('focus').scrollIntoView({behavior: 'smooth'});
  }
</script>


<script>

function filterMatches(num) {

const containerMatches = document.querySelectorAll(`#container_matches div#match_block_${num}.main_container.extra_padding`);

const numChildren = containerMatches.length;

for (let i=0; i< numChildren; i++) {
  
if ( (containerMatches[i].style.display === 'block') ||
    (containerMatches[i].style.display === '') ) {

    containerMatches[i].style.display = 'none';
   } 
   else {
    containerMatches[i].style.display = 'block';

   }
   
  }
}

</script>

<?php
}

?>

</body>
</html>

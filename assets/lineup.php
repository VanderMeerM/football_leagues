
<style>
#pointer:hover {
   cursor: pointer;
}   
</style>

<?php


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ERROR);


$home_team_lineup = [];
$away_team_lineup = [];

$home_startXI = [];
$away_startXI = [];

$home_sub = [];
$away_sub = [];

$array_stat_players = []; 

$idx_home = 1;
$idx_away = 5;

require('../assets/api.php');

if ($_GET['id'] && file_exists($json_lineup_path)) {

 $response_json_lineup = file_get_contents($json_lineup_path, true);

 $response_lineup = json_decode($response_json_lineup, true);

}

else { 
 
$response_lineup = $response['response'][0]['lineups'];


// Sla opstelling op als wedstrijd bestaat... 

    if ( file_exists($json_fixture) && (!file_exists($json_lineup_path)) )

  {

   $json_file_lineup = fopen($json_lineup_path, "w");
    
   fwrite($json_file_lineup, json_encode($response_lineup));
    
   fclose($json_file_lineup);
    
   }
}


// Aanvoerders bepalen (indien aangegeven) en statistieken van spelers ophalen...

if ($response['response'][0]['players'][0]) {

$players_home = $response['response'][0]['players'][0]['players'];
$players_away = $response['response'][0]['players'][1]['players'];

for ($i=0; $i < sizeof($players_home); $i++) {
   if ($players_home[$i]['statistics'][0]['games']['captain']) {
        $home_captain = $players_home[$i]['player']['id'];
   }  

   $array_stat_players += [$players_home[$i]['player']['id'] => 
      array(
     'rating' => $players_home[$i]['statistics'][0]['games']['rating'], 
      'buitenspel' => $players_home[$i]['statistics'][0]['offsides']['total'],
      'passes' => $players_home[$i]['statistics'][0]['passes']['total'],
      'duels' => $players_home[$i]['statistics'][0]['duels']['total']      
      )];
}

for ($i=0; $i < sizeof($players_away); $i++) {
   if ($players_away[$i]['statistics'][0]['games']['captain']) {
      $away_captain = $players_away[$i]['player']['id'];
   }

   $array_stat_players += [$players_away[$i]['player']['id'] => 
      array(
      'rating' => $players_away[$i]['statistics'][0]['games']['rating'], 
      'buitenspel' => $players_away[$i]['statistics'][0]['offsides']['total'],
      'passes' => $players_away[$i]['statistics'][0]['passes']['total'],
      'duels' => $players_away[$i]['statistics'][0]['duels']['total']
      )];
   
}
}

$num_lineups = sizeof($response_lineup);


// Basiselftallen en wisselspelers ophalen..

if (($response_lineup[0]['startXI'] > 0 ) || 
($response_lineup[1]['startXI'] > 0 )) {

// Thuisteam..

for ($i=0; $i < sizeof($response_lineup[0]['startXI']); $i++) {

    array_push($home_startXI, [
    'id' => $response_lineup[0]['startXI'][$i]['player']['id'],
    'name' => $response_lineup[0]['startXI'][$i]['player']['name'],
    'number' => $response_lineup[0]['startXI'][$i]['player']['number'],
    'position' => $response_lineup[0]['startXI'][$i]['player']['pos'],
    'grid' => $response_lineup[0]['startXI'][$i]['player']['grid']
    ]);
}


// Uitteam..

for ($i=0; $i < sizeof($response_lineup[1]['startXI']); $i++) {

    array_push($away_startXI, [
    'id' => $response_lineup[1]['startXI'][$i]['player']['id'],
    'name' => $response_lineup[1]['startXI'][$i]['player']['name'],
    'number' => $response_lineup[1]['startXI'][$i]['player']['number'],
    'position' => $response_lineup[1]['startXI'][$i]['player']['pos'],
    'grid' => $response_lineup[1]['startXI'][$i]['player']['grid']
    ]);
}


// Wisselspelers thuisteam.. 

for ($i=0; $i < sizeof($response_lineup[0]['substitutes']); $i++) {

    array_push($home_sub, [
    'id' => $response_lineup[0]['substitutes'][$i]['player']['id'],
    'name' => $response_lineup[0]['substitutes'][$i]['player']['name'],
    'number' => $response_lineup[0]['substitutes'][$i]['player']['number'],
    'position' => $response_lineup[0]['substitutes'][$i]['player']['pos']
    ]);
}

// Wisselspelers uitteam..

for ($i=0; $i < sizeof($response_lineup[1]['substitutes']); $i++) {

    array_push($away_sub, [
    'id' => $response_lineup[1]['substitutes'][$i]['player']['id'],
    'name' => $response_lineup[1]['substitutes'][$i]['player']['name'],
    'number' => $response_lineup[1]['substitutes'][$i]['player']['number'],
    'position' => $response_lineup[1]['substitutes'][$i]['player']['pos']
    ]);
}


for ($i = 0; $i < $num_lineups; $i++) {
      
    if ($response_lineup[$i]['team']['name'] === $homeTeam) 
       {
        array_push($home_team_lineup, [ 
        'team' => $homeTeam,
        'logo' => $response_lineup[$i]['team']['logo'],
        'color_prim' => '#'.$response_lineup[$i]['team']['colors']['player']['primary'],
        'color_num' => '#'.$response_lineup[$i]['team']['colors']['player']['number'],
        'formation' => $response_lineup[$i]['formation'], 
        'coach' => $response_lineup[$i]['coach']['name'],
        'coach_img' => $response_lineup[$i]['coach']['photo'] 
       ]);
    }

    if ($response_lineup[$i]['team']['name'] === $awayTeam) 
    {
     array_push($away_team_lineup, [ 
     'team' => $awayTeam,
     'logo' => $response_lineup[$i]['team']['logo'],
     'color_prim' => '#'.$response_lineup[$i]['team']['colors']['player']['primary'],
     'color_num' => '#'.$response_lineup[$i]['team']['colors']['player']['number'],
     'formation' => $response_lineup[$i]['formation'], 
     'coach' => $response_lineup[$i]['coach']['name'],
     'coach_img' => $response_lineup[$i]['coach']['photo'] 
        ]);
    }
  }

$lineup_lines_home = str_replace("-","", $home_team_lineup[0]['formation']);
$lineup_lines_away = str_replace("-","", $away_team_lineup[0]['formation']);

$max_num_formation_home = $lineup_lines_home[0]; 
$max_num_formation_away = $lineup_lines_away[0]; 

for ($i=1; $i<strlen($lineup_lines_home); $i++) {
   if ($lineup_lines_home[$i] > $max_num_formation_home) {
      $max_num_formation_home = $lineup_lines_home[$i];
   }  
}

for ($i=1; $i<strlen($lineup_lines_away); $i++) {
   if ($lineup_lines_away[$i] > $max_num_formation_away) {
      $max_num_formation_away = $lineup_lines_away[$i];
   }  
}

  echo '
  <div class="coach_container">
  
  
  <table>
  <tr>
  <td style="background-color: '. $home_team_lineup[0]['color_prim'] .'; color: '.$home_team_lineup[0]['color_num'].'">';


  // Blok coaches.. 

 echo 
 $home_team_lineup[0]['formation'] . '<br>'; 
  
  echo '<u>Coach:</u> ' . $home_team_lineup[0]['coach'] . '<br>    
  <img class="img_coach" src=' . $home_team_lineup[0]['coach_img'] . '></td> 

  <td style="background-color: '. $away_team_lineup[0]['color_prim'] .'; color: '.$away_team_lineup[0]['color_num'].'">'
  . $away_team_lineup[0]['formation'] . '<br>
  
  <u>Coach:</u> ' . $away_team_lineup[0]['coach'] . '<br>
  <img class="img_coach" src=' . $away_team_lineup[0]['coach_img'] . '></td>
  </tr>
  </table>
  </div>'; 

  
  $prevent_loop = true;

echo '<div class="main_container_lineup">

<div class="home_lineup">';


// Logo thuisclub (in opstelling)..

echo '<img id="logo_lineup" src='.$home_team_lineup[0]['logo'].'>';

$stats_keeper_home =  '
rating: ' . $array_stat_players[$home_startXI[0]['id']]['rating'] . '&#013; 
buitenspel: ' . $array_stat_players[$home_startXI[0]['id']]['buitenspel'] . '&#013; 
passes: ' . $array_stat_players[$home_startXI[0]['id']]['passes'] . '&#013; 
duels: ' . $array_stat_players[$home_startXI[0]['id']]['duels'] . ''; 

// Keeper thuisteam.. 
      echo 
      '<div class="center_formation" 
      title="'. (array_key_exists($home_startXI[0]['id'], $array_stat_players) ? $stats_keeper_home : null) .'">
      <div>
      <form class="form_lineup_player" method="post" action="../assets/players.php?id='.$home_startXI[0]['id'].'" target="_blank">
      <img id="pic_player" src="https://media.api-sports.io/football/players/'.$home_startXI[0]['id'].'.png">
       
      <button id="pointer" type="submit" '. ($home_captain == $home_startXI[0]['id'] ? 'class="bold_font"' : null) .'>' . $home_startXI[0]['number'] . '. ' . $home_startXI[0]['name'] . '
       <strong>(K)</strong></button>
        </form>';
       
        for ($s= 0; $s< sizeof($all_team_subst); $s++) {
         if ($home_startXI[0]['id'] == $all_team_subst[$s]['id']) { 

           echo '<form class="form_lineup_player" 
           title="'. (array_key_exists($all_team_subst[$s]['assist_id'], $array_stat_players) ? 'geen data' : null) .'" 

           method="post" action="../assets/players.php?id='. $all_team_subst[$s]['assist_id'] .'" target="_blank">
            <button type="submit" id="pointer">(' . $all_team_subst[$s]['elapsed'] . '"- ' . $all_team_subst[$s]['assist_name'] . ')</button>
               </form>';

            }
      }
      echo '
      </div>
      </div>'; 


   // Verdere opstelling thuisteam..


   while ($idx_home <= 5) {

     echo '<div class="center_formation">';
   
     for ($i=1; $i < sizeof($home_startXI); $i++) {

      $stats_player_home =  'rating: ' . $array_stat_players[$home_startXI[$i]['id']]['rating'] . '&#013; 
      buitenspel: ' . $array_stat_players[$home_startXI[$i]['id']]['buitenspel'] . '&#013; 
      passes: ' . $array_stat_players[$home_startXI[$i]['id']]['passes'] . '&#013; 
      duels: ' . $array_stat_players[$home_startXI[$i]['id']]['duels'] . ''; 

        if (explode(':', $home_startXI[$i]['grid'])[0] == $idx_home) {
       echo '
       <div class="container_player" 
      title="'. (array_key_exists($home_startXI[$i]['id'], $array_stat_players) ? $stats_player_home : null) .'">
        <form class="form_lineup_player" method="post" action="../assets/players.php?id='.$home_startXI[$i]['id'].'" target="_blank">
        <input type="hidden" value="'.$home_startXI[$i]['id'].'" name="stats_player_match">
        <input type="image" id="pic_player" src="https://media.api-sports.io/football/players/'.$home_startXI[$i]['id'].'.png">
       
        <button id="pointer" type="submit" '. ($home_captain == $home_startXI[$i]['id'] ? 'class="bold_font"' : null) .'>' . $home_startXI[$i]['number'] . '. ' . $home_startXI[$i]['name'] . '
       </button></form>';

          
      for ($s= 0; $s< sizeof($all_team_subst); $s++) {
         if ($home_startXI[$i]['id'] == $all_team_subst[$s]['id']) { 

            echo '<form class="form_lineup_player" 
            
            title="'. (array_key_exists($all_team_subst[$s]['assist_id'], $array_stat_players) ? 'geen data' : null) .'"

            method="post" action="../assets/players.php?id='. $all_team_subst[$s]['assist_id'] .'" target="_blank">
                <button type="submit" id="pointer">(' . $all_team_subst[$s]['elapsed'] . '"- ' . $all_team_subst[$s]['assist_name'] . ')</button>
               </form>';
            }
      }
       echo '</div>';
         }
      }
   
      $idx_home++;
        echo '</div>'; 
     }

echo '</div>';

 // Opstelling uitteam..

 echo '<div class="away_lineup">';


 // Logo uitclub (in opstelling)..

 echo '<div style= "display: flex; justify-content: flex-end;">
         <img id="logo_lineup" src='.$away_team_lineup[0]['logo'].'>
      </div>';


    while ($idx_away > 1) {
   
   echo '<div class="center_formation">';

     for ($i = sizeof($away_startXI); $i > 1; $i--) {


      $stats_player_away =  'rating: ' . $array_stat_players[$away_startXI[$i]['id']]['rating'] . '&#013; 
      buitenspel: ' . $array_stat_players[$away_startXI[$i]['id']]['buitenspel'] . '&#013; 
      passes: ' . $array_stat_players[$away_startXI[$i]['id']]['passes'] . '&#013; 
      duels: ' . $array_stat_players[$away_startXI[$i]['id']]['duels'] . ''; 

      if (explode(':', $away_startXI[$i]['grid'])[0] == $idx_away) {
       echo '
       <div class="container_player" 
      title="'. (array_key_exists($away_startXI[$i]['id'], $array_stat_players) ? $stats_player_away : null) .'"
       
        <form class="form_lineup_player" method="post" action="../assets/players.php?id='.$away_startXI[$i]['id'].'" target="_blank">
        <img id="pic_player" src="https://media.api-sports.io/football/players/'.$away_startXI[$i]['id'].'.png">
      
        <button id="pointer" type="submit" '. ($away_captain == $away_startXI[$i]['id'] ? 'class="bold_font"' : null) .'>' . $away_startXI[$i]['number'] . '. ' . $away_startXI[$i]['name'] . '
        </button></form>';
      
        for ($s= 0; $s< sizeof($all_team_subst); $s++) {
         if ($away_startXI[$i]['id'] == $all_team_subst[$s]['id']) { 

         echo '<form class="form_lineup_player" title= "'.$all_team_subst[$s]['assist_id'].'" method="post" action="../assets/players.php?id='. $all_team_subst[$s]['assist_id'] .'" target="_blank">
                <button type="submit" id="pointer">(' . $all_team_subst[$s]['elapsed'] . '"- ' . $all_team_subst[$s]['assist_name'] . ')</button>
               </form>';
            }
      }
      echo '</div>';
         }
      }
      echo '</div>';
      $idx_away--;
     }

$stats_keeper_away =  '
rating: ' . $array_stat_players[$away_startXI[0]['id']]['rating'] . '&#013; 
buitenspel: ' . $array_stat_players[$away_startXI[0]['id']]['buitenspel'] . '&#013; 
passes: ' . $array_stat_players[$away_startXI[0]['id']]['passes'] . '&#013; 
duels: ' . $array_stat_players[$away_startXI[0]['id']]['duels'] . ''; 

     // Keeper uitteam.. 
   echo 
      '<div class="center_formation" 
      title="'. (array_key_exists($away_startXI[0]['id'], $array_stat_players) ? $stats_keeper_away : null) .'">
      <div>
      <form class="form_lineup_player" method="post" action="../assets/players.php?id='.$away_startXI[0]['id'].'" target="_blank">
      <img id="pic_player" src="https://media.api-sports.io/football/players/'.$away_startXI[0]['id'].'.png">
      
       <button id="pointer" type="submit" '. ($away_captain == $away_startXI[0]['id'] ? 'class="bold_font" ' : null) .'>' . $away_startXI[0]['number'] . '. ' . $away_startXI[0]['name'] . '
       <strong>(K)</strong>
      </button></form>';
      
      for ($s= 0; $s< sizeof($all_team_subst); $s++) {

         if ($away_startXI[0]['id'] == $all_team_subst[$s]['id']) { 
             
         echo '<form class="form_lineup_player" title= "'.$all_team_subst[$s]['assist_id'].'" method="post" action="../assets/players.php?id='. $all_team_subst[$s]['assist_id'] .'" target="_blank">
            <button type="submit" id="pointer">(' . $all_team_subst[$s]['elapsed'] . '"- ' . $all_team_subst[$s]['assist_name'] . ')</button>
            </form>';
            }
      }
      echo '
      </div>
      </div>
      </div>'; 


// Knop tonen/verbergen wisselspelers...

echo '
  <div class="btn_sub_players">
  <button id="show_hide_sub_players"> </button>
  </div>
  
  <table id="show_hide" class="table_subs">
  
  <div class="main_container_lineup">';

     if (sizeof($home_sub) > sizeof($away_sub)) {
        $num_sub = $home_sub;
     } else {
        $num_sub = $away_sub;
     }

     for ($i=0; $i < sizeof($num_sub); $i++ ) {

       echo  '
        <tr>

      <td>
        <form style="margin-bottom:0; padding: 3%;" method="post" action="../assets/players.php?id='.$home_sub[$i]['id'].'" target="_blank">
        <input type="hidden" name="openSubstitutes" value ="yes">
        <button id="pointer" type="submit" style="color: black">' . $home_sub[$i]['number'] . '. ' . $home_sub[$i]['name'] . '</button>              
        </form>
        </td> 

       <td>
        <form style="margin-bottom:0; padding: 3%;" method="post" action="../assets/players.php?id='.$away_sub[$i]['id'].'" target="_blank">
        <input type="hidden" name="openSubstitutes" value ="yes">
        <button id="pointer" type="submit" style="color: black">' . $away_sub[$i]['number'] . '. ' . $away_sub[$i]['name'] . '</button>              
        </form>
        </td>'; 
     }

     echo '
     </tr>
     </table>';

    }
    else {
        echo '<div class="nomatches"> Geen details beschikbaar </div>';

    }

?>

<script>
    let showSubPlayers = true;

    const showHideSubPlayers = document.getElementById('show_hide_sub_players');

    const showHideId = document.querySelector('#show_hide');

    showHideSubPlayers.innerText = 'Toon wisselspelers';

    function hideLineUp() {
          showHideId.removeAttribute('class', 'hide');
    showHideSubPlayers.innerText = 'Verberg wisselspelers';
    }

     function showLineUp() {
       showHideId.setAttribute('class', 'hide');
    showHideSubPlayers.innerText = 'Toon wisselspelers';
      localStorage.removeItem("substitutes");

    }

    if (localStorage.getItem("substitutes")) {
      hideLineUp();
    showSubPlayers = !showSubPlayers;
    } 
    else {
   showLineUp();
    }

    showHideSubPlayers.addEventListener('click', () => {

        showSubPlayers = !showSubPlayers;

        if (showSubPlayers) {
           showLineUp();   
        } 
        else {
           hideLineUp();
        }       

        })
</script>
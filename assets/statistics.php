
<?php 

$response_statistics = $response['response'][0]['statistics'];


echo '<div class="stats_main_container">';

echo '<div class="stats_home">

<div style="padding-left: 2%">';

for ($i=0; $i < sizeof($response_statistics[0]['statistics']); $i++) {

if (array_key_exists($response_statistics[0]['statistics'][$i]['type'], $array_statistics)) {

    if ($response_statistics[0]['statistics'][$i]['type'] === 'Ball Possession') {
      $perc_bp_home = $response_statistics[0]['statistics'][$i]['value'];
    }

  if ($response_statistics[0]['statistics'][$i]['type'] != 'Ball Possession') {

  echo
  $array_statistics[$response_statistics[0]['statistics'][$i]['type']] . ': '
. $response_statistics[0]['statistics'][$i]['value']
  . '<br>';
  }


}}

echo '
</div>
</div>

<div class="stats_away">';

for ($i=0; $i < sizeof($response_statistics[0]['statistics']); $i++) {

if (array_key_exists($response_statistics[1]['statistics'][$i]['type'], $array_statistics)) {

  if ($response_statistics[1]['statistics'][$i]['type'] === 'Ball Possession') {
      $perc_bp_away = $response_statistics[1]['statistics'][$i]['value'];
   }
    
     if ($response_statistics[1]['statistics'][$i]['type'] != 'Ball Possession') {

    echo $array_statistics[$response_statistics[1]['statistics'][$i]['type']] . ': ' 
    . $response_statistics[1]['statistics'][$i]['value'] . 
    '<br>';
    }
    
    }   
  }

echo '
</div>
</div>';

$perc_bp_home = explode('%', $perc_bp_home)[0];
$perc_bp_away = explode('%', $perc_bp_away)[0];


if (($perc_bp_home) && ($perc_bp_away)) {

echo '

<div class="graph_bp">

<div>Balbezit</div>

<div style="padding: 0 3%;"> ' . $perc_bp_home . '%</div>

<hr style="width: '.($perc_bp_home/2).'%;">
<hr style="width: '.($perc_bp_away/2).'%; height: 2px;">

<div style="padding: 0 3%;"> ' . $perc_bp_away . '%</div>
</div>';

}
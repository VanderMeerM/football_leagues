
<?php 

$response_statistics = $response['response'][0]['statistics'];
$array_stats_home = [];
$array_stats_away = [];

if ($response_statistics !=null) {

echo '<div class="stats_main_container">';

echo '<div class="stats_home">

<div style="padding-left: 2%">';

for ($i=0; $i < sizeof($response_statistics[0]['statistics']); $i++) {

if (array_key_exists($response_statistics[0]['statistics'][$i]['type'], $array_statistics)) {

    if ($response_statistics[0]['statistics'][$i]['type'] === 'Ball Possession') {
      $perc_bp_home = $response_statistics[0]['statistics'][$i]['value'];
    }

  if ($response_statistics[0]['statistics'][$i]['type'] != 'Ball Possession') {

  $array_stats_home += [
    $array_statistics[$response_statistics[0]['statistics'][$i]['type']] => $response_statistics[0]['statistics'][$i]['value']];

 }

}}

ksort($array_stats_home);

 $val_tot_home = $array_stats_home['Totaal'];
 $val_acc_home = $array_stats_home['Passes'];

 if ($val_tot_home) {
 $val_perc = round(($val_acc_home / $val_tot_home), 1) * 100;
}

  foreach($array_stats_home as $key => $value) {
    if ($key === 'Passes' && $val_perc) {
     
      echo $key . ': ' . $value  .' / '.$val_tot_home.' ('.$val_perc.'%) <br>';
    } else if ($key != 'Totaal') {
    echo $key . ': ' . $value  .'<br>';
    }
   }

  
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

    $array_stats_away += [
    $array_statistics[$response_statistics[1]['statistics'][$i]['type']] => $response_statistics[1]['statistics'][$i]['value']];
  
    }
    
    }   
  }

ksort($array_stats_away);

 $val_tot_away = $array_stats_away['Totaal'];
 $val_acc_away = $array_stats_away['Passes'];

if ($val_tot_away) {
 $val_perc = round(($val_acc_away / $val_tot_away), 1) * 100;
}

  foreach($array_stats_away as $key => $value) {
    if ($key === 'Passes' && $val_perc) {
     
      echo $key . ': ' . $value  .' / '.$val_tot_away.' ('.$val_perc.'%) <br>';
    } else if ($key != 'Totaal') {
    echo $key . ': ' . $value  .'<br>';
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
<hr style="width: '.($perc_bp_away/2).'%; height: 2px; margin-top: 1px;">


<div style="padding: 0 3%;"> ' . $perc_bp_away . '%</div>
</div>';

}
}

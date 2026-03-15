<?php

function check_link($str)
{
    if(preg_match('@((https?://)?([-\w]+\.[-\w\.]+)+\w(:\d+)?(/([-\w/_\.~]*(\?\S+)?)?)*)@', $str) || preg_match('/<a\s[^>]*href\s*=\s*"((?!https?:\/\/)[^"]*)"[^>]*>/i',$str)){
        return true;
    }

}

function bad_words($text){
    $badwords = array('dio', 'merda', 'cazzo', 'porco', 'minchia', 'mafia', 'madonna', 'negro', 'merda', 'santo', 'santi', 'nazista', 'fascista', 'pulla', 'puttana', 'troia', 'zoccola', 'sorca', 'pene', 'pisello', 'figa', 'vagina', 'fessa', 'stupro', 'orgia', 'frocio', 'coglione', 'testicolo', 'disabile', 'ebrei', 'ebreo', 'muori', 'ammazzati', 'sparati', 'impiccati', 'suicidati', 'ammazzo');

    $count = 0;

    foreach ($badwords as $a) {
        $count += substr_count(strtolower($text), $a);
    }

    return $count;
}



function the_algo($author, $ispremium, $text){
    $score = 1;
    // +0.5 -> scritto correttamente
    // -0.5 -> link


    // +1.5 -> post con più di 25 caratteri
    // + 1 -> post con meno di 100 caratteri


    // + 1.0 -> verificato
    // + 0.5 -> non verificato



    // + 3 -> biktoz
    // + 3 -> alexis
    // + 3 -> federico

    //premio 0 parolaccie -> random da 0 a 3




    $score -= bad_words($text) * 1.8;



    if(check_link($text)){
        $score -= 0.5;
    }



    if(strlen($text) > 25 ){
        $score += 1.5;
    }

    if(strlen($text) > 25 && strlen($text) < 100){
        $score += 1;
    }





    if($ispremium == "true"){
        $score += 1;
    }else{
        $score += 0.5;
    }




    //autori
    if($author == "biktoz"){
        $score += 5;
    }

    if($author == "alexis"){
        $score += 5;
    }




    //Premio
    if(bad_words($text) == 0){
        $score += random_int(0, 3);
    }
    


    if($score < 0){
        $score = 0;
    }

    return $score;

}
?>
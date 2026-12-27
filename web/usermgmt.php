<?php
/*
 *  brisk - usermgmt.php
 *
 *  Copyright (C) 2014      Matteo Nastasi
 *                          mailto: nastasi@alternativeoutput.it
 *                                  matteo.nastasi@milug.org
 *                          web: http://www.alternativeoutput.it
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License as published
 * by the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful, but
 * WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU
 * Affero General Public License for more details.
 *
 * You should have received a copy of the GNU Affero General Public License
 * along with this program. If not, see <https://www.gnu.org/licenses/>.
 *
 */

foreach (array("HTTP_HOST", "DOCUMENT_ROOT") as $i) {
    if (isset($_SERVER[$i])) {
        $$i = $_SERVER[$i];
        }
    }

foreach (array("pazz") as $i) {
    if (isset($_POST[$i])) {
        $$i = $_POST[$i];
        }
    }

foreach (array("sess") as $i) {
    if (isset($_COOKIE[$i])) {
        $$i = $_COOKIE[$i];
        }
    }

foreach (array("sess") as $i) {
    if (isset($_COOKIE[$i])) {
        $$i = $_COOKIE[$i];
        }
    }

$G_base = "";

$mlang_umgmt = array( 'nu_psubj' => array( 'it' => 'Brisk: credenziali di accesso.',
                                           'en' => 'Brisk: credentials.'),
                      'nu_ptext' => array( 'it' =>
'Ciao, sono l\' amministratore del sito di Brisk.

La verifica del tuo indirizzo di posta elettronica e del tuo nickname è andata a buon fine, per accedere al sito
d\'ora in poi potrai utilizzare l\' utente \'%s\' e la password \'%s\'.

Benvenuto e buone partite, mop.',
                                           'en' => 'EN ptext [%s] [%s]'),
                      'nu_phtml' => array( 'it' => 'Ciao, sono l\' amministratore del sito di Brisk.<br><br>
La verifica del tuo indirizzo di posta elettronica e del tuo nickname è andata a buon fine.<br><br>Per accedere al  sito d\'ora in poi potrai usare l\' utente \'%s\' e la password \'%s\'.<br><br>
Benvenuto e buone partite, mop.<br>',
                                           'en' => 'EN phtml [%s] [%s]'),
                      /* the page of the moderators: they are players, not programmers */
                      'mg_title'       => array( 'it' => 'Brisk: gestione nuovi utenti',
                                                 'en' => 'Brisk: email verified user management'),
                      'mg_head'        => array( 'it' => 'Gestione nuovi utenti',
                                                 'en' => 'E-mail verified user management'),
                      'mg_logged'      => array( 'it' => 'Entrato come <b>%s</b>%s',
                                                 'en' => 'Logged as <b>%s</b>%s'),
                      'mg_moder'       => array( 'it' => ' (moderatore)',
                                                 'en' => ' (moderator)'),
                      'mg_result'      => array( 'it' => 'Esito:',
                                                 'en' => 'Result:'),
                      'mg_th_account'  => array( 'it' => 'Nickname richiesto',
                                                 'en' => 'Requested nickname'),
                      'mg_th_nicktmp'  => array( 'it' => 'Nome provvisorio',
                                                 'en' => 'Temporary nickname'),
                      'mg_th_email'    => array( 'it' => 'Email',
                                                 'en' => 'EMail'),
                      'mg_th_guar'     => array( 'it' => 'Garante',
                                                 'en' => 'Guar'),
                      'mg_th_appr'     => array( 'it' => 'Nuovo utente',
                                                 'en' => 'New user'),
                      'mg_th_date'     => array( 'it' => 'Data',
                                                 'en' => 'Date'),
                      'mg_yes'         => array( 'it' => 'Sì',
                                                 'en' => 'Yes'),
                      'mg_no'          => array( 'it' => 'No',
                                                 'en' => 'No'),
                      'mg_accept'      => array( 'it' => 'Accetta',
                                                 'en' => 'Accept'),
                      'mg_delete'      => array( 'it' => 'Cancella',
                                                 'en' => 'Delete'),
                      'mg_refuse'      => array( 'it' => 'Rifiuta il nome',
                                                 'en' => 'Refuse nickname'),
                      'mg_ban'         => array( 'it' => 'Rifiuta e blocca',
                                                 'en' => 'Refuse and block'),
                      'mg_ban_ask'     => array( 'it' => 'Rifiutare e bloccare %s?',
                                                 'en' => 'Refuse and block %s?'),
                      'mg_refused'     => array( 'it' => 'nome rifiutato',
                                                 'en' => 'refused'),
                      'mg_date_fmt'    => array( 'it' => 'd/m/Y H:i',
                                                 'en' => 'Y-m-d H:i'),
                      'mg_checked'     => array( 'it' => 'Giocatori selezionati:',
                                                 'en' => 'Checked players:'),
                      'mg_none'        => array( 'it' => 'Nessun giocatore selezionato.',
                                                 'en' => 'No player checked.'),
                      'mg_bulk_accept' => array( 'it' => 'Giocatori selezionati: %n. Accettarli?',
                                                 'en' => 'Checked players: %n. Accept them?'),
                      'mg_bulk_delete' => array( 'it' => 'Giocatori selezionati: %n. Cancellarli?',
                                                 'en' => 'Checked players: %n. Delete them?'),
                      'mg_bulk_refuse' => array( 'it' => 'Giocatori selezionati: %n. Rifiutare il loro nome?',
                                                 'en' => 'Checked players: %n. Refuse their nicknames?'),
                      'mg_bulk_ban'    => array( 'it' => 'Giocatori selezionati: %n. Rifiutarli e bloccarli (account disattivato, email non più usabile)?',
                                                 'en' => 'Checked players: %n. Refuse and block them (account disabled, e-mail not usable again)?'),
                      'mg_ban_sure'    => array( 'it' => "Stai per rifiutare e bloccare %n giocatori:\n%s\n\nPer confermare scrivi: %w",
                                                 'en' => "You are going to refuse and block %n players:\n%s\n\nTo confirm write: %w"),
                      'mg_ban_word'    => array( 'it' => 'Sono sicuro',
                                                 'en' => 'I am sure'),
                      'mg_no_tmp'      => array( 'it' => 'Nessuna azione per %s: non ha un nome da rifiutare.',
                                                 'en' => 'Nothing done for %s: it has no nickname to refuse.'),
                      'mg_admin_only'  => array( 'it' => 'Solo l\'amministratore può cancellare (per un nome offensivo usa "Rifiuta e blocca").',
                                                 'en' => 'Only the administrator can delete (for an offensive nickname use "Refuse and block").'),
                      'mg_approved'    => array( 'it' => 'Nome %s approvato (prima si vedeva come %s)',
                                                 'en' => 'nickname %s approved, it was seen as %s'),
                      'mg_accepted'    => array( 'it' => 'Utente %s accettato: la password è stata mandata per email.',
                                                 'en' => 'User %s accepted: the password was sent by e-mail.'),
                      'mg_refused_ok'  => array( 'it' => 'Nome %s rifiutato: continua a giocare come %s',
                                                 'en' => 'Nickname %s refused, it keeps playing seen as %s'),
                      'mg_bad_token'   => array( 'it' => 'Nessuna azione eseguita: dopo l\'apertura della pagina la sessione è cambiata, forse per un nuovo login. Qui sotto c\'è la lista aggiornata: riprova da qui.',
                                                 'en' => 'Nothing done: the session has changed since the page was opened, maybe for a new login. The updated list is below: try again from here.'),
                      'mg_reason_ask'  => array( 'it' => 'Perché rifiuti questo nickname? Facoltativo: se lo scrivi, lo leggerà il giocatore nella mail (massimo 60 caratteri).',
                                                 'en' => 'Why do you refuse this nickname? Optional: if written, the player will read it in the e-mail (60 characters at most).'),
                      'mg_reason_one'  => array( 'it' => 'Stai rifiutando il nickname %s. Motivo facoltativo: se lo scrivi, lo leggerà il giocatore nella mail (massimo 60 caratteri).',
                                                 'en' => 'You are refusing the nickname %s. Optional reason: if written, the player will read it in the e-mail (60 characters at most).'),
                      'mg_accept_ask'  => array( 'it' => 'Stai accettando il nickname %s. Confermi?',
                                                 'en' => 'You are accepting the nickname %s. Do you confirm?'),
                      'mg_not_waiting' => array( 'it' => 'Nessuna azione per %s: non è più in attesa di controllo.',
                                                 'en' => 'Nothing done for %s: it is not waiting for a check any more.'),
                      'mg_nomail'      => array( 'it' => '%s: la mail non è partita, quindi non è stato cambiato niente. Riprova più tardi.',
                                                 'en' => '%s: the e-mail was not sent, so nothing was changed. Try again later.'),
                      'mg_not_saved'   => array( 'it' => '%s: la mail è partita ma la modifica non è stata salvata. Controlla la lista e, se è ancora in attesa, ripeti l\'azione.',
                                                 'en' => '%s: the e-mail was sent but the change was not saved. Check the list and, if it is still waiting, do it again.'),
                      'mg_busy'        => array( 'it' => '%s: ci sta già lavorando qualcun altro, riprova tra poco.',
                                                 'en' => '%s: someone else is working on it right now, try again shortly.'),
                      'mg_reason_long' => array( 'it' => 'Motivo troppo lungo: massimo 60 caratteri. Accorcialo.',
                                                 'en' => 'Reason too long: 60 characters at most. Please shorten it.'),
                      'mg_back'        => array( 'it' => 'Torna alla lista',
                                                 'en' => 'Back to the list'),
                      'mg_banned'      => array( 'it' => 'Rifiutato e bloccato: %s (la sua email non si può più usare)',
                                                 'en' => '%s refused and blocked: the e-mail cannot be used again')
                      );


ini_set("max_execution_time",  "240");

require_once($G_base."Obj/brisk.phh");
require_once($G_base."Obj/user.phh");
require_once($G_base."Obj/auth.phh");
require_once($G_base."Obj/mail.phh");
require_once($G_base."Obj/dbase_base.phh");
require_once($G_base."Obj/dbase_{$G_dbasetype}.phh");
require_once($G_base."briskin5/Obj/briskin5.phh");
require_once($G_base."briskin5/Obj/placing.phh");
require_once($G_base."spush/brisk-spush.phh");
require_once($G_base."index_wr.php");

/* one command on the control channel of the daemon: its reply, FALSE if
   the channel did not answer */
function auth_ask($cmd)
{
    $socket = FALSE;
    $ret = FALSE;
    $stp = 0;
    $cmd_ser = cmd_serialize($cmd);
    $cmd_len = mb_strlen($cmd_ser, "ASCII");

    do {
        /* the control channel follows the daemon: a unix socket beside the
           pool, or a port on the machine it runs on. See brisk-spush.phh. */
        if (($socket = stream_socket_client(spu_admin_url(USOCK_PATH_PFX))) == FALSE)
            break;
        $stp = 1;
        if (($rwr = fwrite($socket, $cmd_ser, $cmd_len)) == FALSE
            || $rwr != $cmd_len)
            break;
        fflush($socket);
        $stp = 2;
        if (($buf = fread($socket, 4096)) == FALSE)
            break;
        $res = cmd_deserialize($buf);
        $stp = 3;
        if (!isset($res['val']))
            break;
        $ret = $res;
        $stp = 4;
    } while (0);
    if ($socket != FALSE)
        fclose($socket);

    if ($stp < 4) {
        echo "STP: $stp<br>";
    }
    return ($ret);
}

/* the flags of the user, as userauth gives them back: an admin
   (USER_FLAG_TY_ADMIN) or a user with USER_FLAG_TY_MODER (bin/users_manage.sh
   moder <user>), with its own session; FALSE for the others.
   $G_umgmt_who: who is acting, for the log of the actions */
$G_umgmt_who = "";

function check_auth()
{
    GLOBAL $G_alarm_passwd, $G_umgmt_who, $sess, $_SERVER;

    if (array_key_exists("HTTP_X_REAL_IP", $_SERVER)) {
        $remote_ip = $_SERVER["HTTP_X_REAL_IP"];
    }
    else {
        $remote_ip = $_SERVER["REMOTE_ADDR"];
    }
    $private = md5($G_alarm_passwd.$remote_ip.$sess);
    $res = auth_ask(array("cmd" => "userauth", "sess" => $sess, "private" => $private,
                          "the_end" => "true"));
    if ($res == FALSE || $res['val'] != 200) {
        return (FALSE);
    }
    $flags = (int)$res['flags'];
    if (($flags & (USER_FLAG_TY_ADMIN | USER_FLAG_TY_MODER)) == 0x00) {
        return (FALSE);
    }
    $G_umgmt_who = $res['login'];
    return ($flags);
}

/* every action of the page, with who did it: LEGAL_PATH/usermgmt.log
   (unix time | who | ip | action | login) */
function umgmt_log($action, $login)
{
    GLOBAL $G_umgmt_who, $_SERVER;

    $remote_ip = (array_key_exists("HTTP_X_REAL_IP", $_SERVER) ? $_SERVER["HTTP_X_REAL_IP"]
                  : $_SERVER["REMOTE_ADDR"]);
    if (($log_file = @fopen(LEGAL_PATH."/usermgmt.log", 'a')) != FALSE) {
        fwrite($log_file, sprintf("%ld|%s|%s|%s|%s|\n", time(), $G_umgmt_who, $remote_ip, $action, $login));
        fclose($log_file);
    }
    else {
        error_log(sprintf("usermgmt: the log of the actions cannot be written (%s %s)", $action, $login));
    }
}

/* a text of the page in the language of the site ($mlang_umgmt) */
function umgmt_txt($key)
{
    GLOBAL $mlang_umgmt, $G_lang;

    return ($mlang_umgmt[$key][$G_lang]);
}

/* the login shown in the row of the account $code when the list was made: a
   player can ask another nickname after a refusal, so the code alone does not
   tell which name was checked; "" if the form does not have it */
function umgmt_row_login($code)
{
    if (!isset($_POST['f_login']) || !is_array($_POST['f_login'])
        || !isset($_POST['f_login'][$code]) || !is_string($_POST['f_login'][$code]))
        return ("");
    return ($_POST['f_login'][$code]);
}

/* the version of the nickname request (users.nick_req_ver) shown in the row
   of the account $code: a player can ask again a nickname already refused,
   and the login alone would match an old page; -1 if the form does not have
   it, that matches no row */
function umgmt_row_ver($code)
{
    if (!isset($_POST['f_ver']) || !is_array($_POST['f_ver'])
        || !isset($_POST['f_ver'][$code]) || !is_string($_POST['f_ver'][$code])
        || !preg_match('/^[0-9]{1,9}$/', $_POST['f_ver'][$code]))
        return (-1);
    return ((int)$_POST['f_ver'][$code]);
}

/* the message for a row that is not any more as the form showed it */
function umgmt_not_waiting($code, $login)
{
    return (umgmt_result('mg_not_waiting', $code, $login));
}

/* Every action on an account goes this way: umgmt_book(), check that it is still
   as the form showed it, send the mail, and only when it is sent change the
   account and COMMIT; ROLLBACK if anything goes wrong. A mail not sent changes
   nothing: the account stays in the list and the action can be done again.
   The rows are changed after the mail, never before: a row changed and not yet
   committed would stop who writes on it, the spush daemon too, for all the time
   of the mail. */

/* open the transaction and book the account $code, against two moderators that
   act on it together: "" or, with the transaction closed, the message to show */
function umgmt_book($bdb, $code, $login)
{
    if ($bdb->transaction('BEGIN') != FALSE && $bdb->user_book($code))
        return ("");
    $bdb->transaction('ROLLBACK');
    return (umgmt_result('mg_busy', $code, $login));
}

/* one line of the results about an account */
function umgmt_result($key, $code, $login)
{
    return (eschtml(sprintf(umgmt_txt($key), ($login != "" ? $login : "#" . $code))) . "<br>\n");
}

/* $what is the action, for the logs; FALSE if the mail is not sent */
function umgmt_mail($what, $usr_obj, $subj, $body_txt, $body_htm)
{
    /* not the text of the mail: it can have the password in clear */
    log_step(sprintf("[%s], [%s]\n", $usr_obj->email, $subj));
    if (brisk_mail($usr_obj->email, "Utente Brisk {$usr_obj->login}", $subj, $body_txt, $body_htm) != FALSE)
        return (TRUE);
    error_log(sprintf("usermgmt: mail send FAILED (%s %s)", $what, $usr_obj->login));
    umgmt_log("mail-failed", $usr_obj->login . " (" . $what . ")");
    return (FALSE);
}

/* the mail is sent but the change is not saved: ROLLBACK and the message */
function umgmt_not_saved($bdb, $what, $usr_obj)
{
    $bdb->transaction('ROLLBACK');
    error_log(sprintf("usermgmt: mail sent but change NOT SAVED (%s %s)", $what, $usr_obj->login));
    umgmt_log("not-saved", $usr_obj->login . " (" . $what . ")");
    return (umgmt_result('mg_not_saved', $usr_obj->code, $usr_obj->login));
}

/* the token against the forged requests (CSRF), in every form of the page: the
   session signed with a key of the server. Another site can make the browser
   send a form with the cookie of the session, but it cannot know the token.
   Nothing to keep on the server; it is good for the whole session, in every
   tab: the old pages are a matter of the checks on the data, see
   umgmt_row_login() and umgmt_row_ver() */
function umgmt_token()
{
    GLOBAL $G_alarm_passwd, $sess;

    return (hash_hmac('sha256', (string)$sess, hash('sha256', 'umgmt-csrf|' . $G_alarm_passwd)));
}

function umgmt_token_check()
{
    return (isset($_POST['f_token']) && is_string($_POST['f_token'])
            && hash_equals(umgmt_token(), $_POST['f_token']));
}

function umgmt_token_field()
{
    return (sprintf("<input type=\"hidden\" name=\"f_token\" value=\"%s\">\n", umgmt_token()));
}

/* the attribute of the forms of the imported and of the mailed users: with
   nothing checked say it, as the main list does, and do not send the form */
function umgmt_onsubmit_checked()
{
    return (sprintf("onsubmit=\"if (this.querySelector('input[type=checkbox]:checked')) return true; alert(%s); return false;\"",
                    htmlspecialchars(json_encode(umgmt_txt('mg_none')), ENT_QUOTES)));
}

/* Post/Redirect/Get: the results of an action are kept in a file of the
   temporary directory, named by a random code that only the cookie of the
   browser knows, and the browser is sent back to the list with a GET. A
   reload asks the list again and does not send the form a second time.
   FALSE if they cannot be kept: the page is shown at once, as before */
define('UMGMT_RES_PFX', 'brisk_umgmt_');
define('UMGMT_RES_TTL', 3600);

function umgmt_result_save($status)
{
    $dir = sys_get_temp_dir();

    /* the results nobody came to read */
    foreach (glob($dir . "/" . UMGMT_RES_PFX . "*") ?: array() as $old) {
        if (($mtime = @filemtime($old)) !== FALSE && $mtime < time() - UMGMT_RES_TTL)
            @unlink($old);
    }
    $res_code = bin2hex(random_bytes(16));
    $res_file = $dir . "/" . UMGMT_RES_PFX . $res_code;
    if (@file_put_contents($res_file, $status, LOCK_EX) === FALSE) {
        error_log("usermgmt: the results of the action cannot be kept in " . $dir);
        return (FALSE);
    }
    @chmod($res_file, 0600);
    setcookie('umgmt_res', $res_code, array('httponly' => TRUE, 'samesite' => 'Strict'));

    return (TRUE);
}

/* the end of every POST: back to the same page with a GET, that shows the
   results; it returns only if they cannot be kept */
function umgmt_result_redirect($status)
{
    if (umgmt_result_save($status)) {
        header("Location: " . $_SERVER['REQUEST_URI'], TRUE, 303);
        exit;
    }
}

/* the results kept by umgmt_result_save(), once: "" if there are none */
function umgmt_result_take()
{
    if (!isset($_COOKIE['umgmt_res']) || !is_string($_COOKIE['umgmt_res']))
        return ("");
    setcookie('umgmt_res', '', array('expires' => 1, 'httponly' => TRUE, 'samesite' => 'Strict'));
    if (preg_match('/^[0-9a-f]{32}$/', $_COOKIE['umgmt_res']) != 1)
        return ("");
    $res_file = sys_get_temp_dir() . "/" . UMGMT_RES_PFX . $_COOKIE['umgmt_res'];
    if (($status = @file_get_contents($res_file)) === FALSE)
        return ("");
    @unlink($res_file);

    return ($status);
}

/* the moderators do not delete: deleting frees the e-mail */
function umgmt_admin_only($flags, &$status)
{
    if ($flags & USER_FLAG_TY_ADMIN)
        return (TRUE);
    $status .= eschtml(umgmt_txt('mg_admin_only')) . "<br>";
    return (FALSE);
}

$s_style = "
<style>
     table.the_tab {
            border-collapse: collapse;
            margin: 8px;
            }

     table.the_tab td {
            border: 1px solid black;
            padding: 8px;
            }

     table.the_tab th {
            border: 1px solid black;
            padding: 4px 8px;
            background: #eee;
            }

     table.the_tab td.email {
            white-space: nowrap;
            min-width: 14em;
            }

     div.result {
            border: 1px solid #888;
            background: #ffffe0;
            padding: 8px;
            margin: 8px 0;
            }
</style>";

function main() {
    GLOBAL $s_style, $G_dbpfx, $G_lang, $G_alarm_passwd, $G_proto, $G_domain, $G_webbase;
    GLOBAL $mlang_umgmt, $mlang_indwr, $f_mailusers, $sess, $_POST, $_SERVER, $G_umgmt_who;


    $curtime = time();
    $status = "";

    if (($flags = check_auth()) === FALSE) {
        echo "Authentication failed";
        exit;
    }
    $who_line = sprintf("<p>" . umgmt_txt('mg_logged') . "</p>", eschtml($G_umgmt_who),
                        (!($flags & USER_FLAG_TY_ADMIN) ? umgmt_txt('mg_moder') : ""));

    /* nothing is checked, unless the administrator asks for it with f_check in
       the address: a wrong click on the buttons at the bottom must not touch
       every player */
    $check_all = (isset($_GET['f_check']) && ($flags & USER_FLAG_TY_ADMIN));

    /* the only check of the token, for all the forms: without it the POST is
       emptied, so no action below can start */
    $is_post = (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] == 'POST');
    if (!$is_post) {
        /* the results of the action that sent the browser here */
        $status .= umgmt_result_take();
    }
    else if (!umgmt_token_check()) {
        $status .= eschtml(umgmt_txt('mg_bad_token')) . "<br>";
        $_POST = array();
    }

    if (isset($_GET['do']) && $_GET['do'] == 'newuser') {
        /* the users imported by hand are a matter of the administrator */
        if (!($flags & USER_FLAG_TY_ADMIN)) {
            echo "Only the administrator can manage the imported users.";
            exit;
        }
        if (isset($_POST['f_accept'])) {
            $action = "accept";
        }
        else if (isset($_POST['f_delete'])) {
            $action = "delete";
        }
        else {
            $action = "show";
        }

        if ($action == "accept") {
            foreach($_POST as $key => $value) {
                if (substr($key, 0, 9) != "f_newuser")
                    continue;

                $id = (int)substr($key, 9);
                if ($id <= 0)
                    continue;

                // check existence of username or email
                $is_trans = FALSE;
                $res = FALSE;
                do {
                    if (($bdb = BriskDB::create()) == FALSE)
                        break;

                    if (($busy = umgmt_book($bdb, $id, "")) != "") {
                        $status .= $busy;
                        break;
                    }
                    $is_trans = TRUE;

                    // retrieve list added users
                    $usr_sql = sprintf("
SELECT usr.*, guar.login AS guar_login
     FROM %susers_vis AS usr
     JOIN %susers AS guar ON guar.code = usr.guar_code
     WHERE usr.type & (CAST (X'%x' as integer)) = (CAST (X'%x' as integer))
         AND usr.disa_reas = %d AND usr.code = %d;",
                               $G_dbpfx, $G_dbpfx,
                               USER_FLAG_TY_DISABLE, USER_FLAG_TY_DISABLE,
                               USER_DIS_REA_NU_ADDED, $id);
                    if (($usr_pg = pg_query($bdb->dbconn->db(), $usr_sql)) == FALSE) {
                        log_crit("stat-day: select from tournaments failed");
                        break;
                    }
                    $usr_n = pg_num_rows($usr_pg);
                    if ($usr_n != 1) {
                        $status .= sprintf("Inconsistency for code %d, returned %d records, skipped.<br>",
                                          $id, $usr_n);
                        break;
                    }

                    $usr_obj = pg_fetch_object($usr_pg, 0);

                    if (($mail_code = $bdb->mail_reserve_code()) == FALSE) {
                        error_log("usermgmt: mail reserve code FAILED");
                        break;
                    }
                    $hash = md5($curtime . $G_alarm_passwd . $usr_obj->login . $usr_obj->email);

                    $confirm_page = sprintf("%s://%s/%s/mailmgr.php?f_act=checkmail&f_code=%d&f_hash=%s",
                                            $G_proto, $G_domain, $G_webbase, $mail_code, $hash);
                    $subj = sprintf($mlang_indwr['nu_msubj'][$G_lang], $usr_obj->login);
                    if (($usr_obj->type & USER_FLAG_TY_APPR) == USER_FLAG_TY_APPR) {
                        $body_txt = sprintf($mlang_indwr['ap_mtext'][$G_lang],
                                            $usr_obj->login, $confirm_page);
                        $body_htm = sprintf($mlang_indwr['ap_mhtml'][$G_lang],
                                            $usr_obj->login, $confirm_page);
                    }
                    else {
                        $body_txt = sprintf($mlang_indwr['nu_mtext'][$G_lang],
                                            $usr_obj->guar_login, $usr_obj->login, $confirm_page);
                        $body_htm = sprintf($mlang_indwr['nu_mhtml'][$G_lang],
                                            $usr_obj->guar_login, $usr_obj->login, $confirm_page);
                    }

                    $mail_item = new MailDBItem($mail_code, $usr_obj->code, MAIL_TYP_CHECK,
                                                $curtime, $subj, $body_txt, $body_htm, $hash);

                    if (umgmt_mail("newuser-accept", $usr_obj, $subj, $body_txt, $body_htm) == FALSE) {
                        $status .= umgmt_result('mg_nomail', $usr_obj->code, $usr_obj->login);
                        break;
                    }
                    // change the state and save the mail
                    if ($bdb->user_update_flag_ty($usr_obj->code, USER_FLAG_TY_DISABLE,
                                                  TRUE, USER_DIS_REA_NU_ADDED,
                                                  TRUE, USER_DIS_REA_NU_MAILED) == FALSE
                        || $mail_item->store($bdb) == FALSE
                        || $bdb->transaction('COMMIT') == FALSE) {
                        $status .= umgmt_not_saved($bdb, "newuser-accept", $usr_obj);
                        $is_trans = FALSE;
                        break;
                    }
                    $status .= sprintf("status change for %s: SUCCESS<br>", eschtml($usr_obj->login));
                    umgmt_log("newuser-accept", $usr_obj->login);
                    $res = TRUE;
                } while(FALSE);
                if ($res == FALSE) {
                    $status .= sprintf("Error occurred during accept action<br>");
                    if ($is_trans)
                        $bdb->transaction('ROLLBACK');
                    break;
                }
            }
        } // else if ($action == "accept") {
        else if ($action == "delete") {
            foreach($_POST as $key => $value) {
                if (substr($key, 0, 9) != "f_newuser")
                    continue;

                $id = (int)substr($key, 9);
                if ($id <= 0)
                    continue;

                // check existence of username or email
                $is_trans = FALSE;
                $res = FALSE;
                do {
                    if (($bdb = BriskDB::create()) == FALSE)
                        break;

                    if (($busy = umgmt_book($bdb, $id, "")) != "") {
                        $status .= $busy;
                        break;
                    }
                    $is_trans = TRUE;

                    // retrieve list added users
                    $usr_sql = sprintf("
SELECT usr.*, guar.login AS guar_login
     FROM %susers_vis AS usr
     JOIN %susers AS guar ON guar.code = usr.guar_code
     WHERE usr.type & (CAST (X'%x' as integer)) = (CAST (X'%x' as integer))
         AND usr.disa_reas = %d AND usr.code = %d;",
                               $G_dbpfx, $G_dbpfx,
                               USER_FLAG_TY_DISABLE, USER_FLAG_TY_DISABLE,
                               USER_DIS_REA_NU_ADDED, $id);
                    if (($usr_pg = pg_query($bdb->dbconn->db(), $usr_sql)) == FALSE) {
                        log_crit("stat-day: select from tournaments failed");
                        break;
                    }
                    $usr_n = pg_num_rows($usr_pg);
                    if ($usr_n != 1) {
                        $status .= sprintf("Inconsistency for code %d, returned %d records, skipped.<br>",
                                          $id, $usr_n);
                        break;
                    }

                    $usr_obj = pg_fetch_object($usr_pg, 0);

                    // retrieve list added users
                    $usr_sql = sprintf("
                         DELETE FROM %susers
                             WHERE (type & (CAST (X'%x' as integer))) = (CAST (X'%x' as integer))
                               AND disa_reas = %d AND code = %d;",
                               $G_dbpfx, USER_FLAG_TY_DISABLE, USER_FLAG_TY_DISABLE,
                               USER_DIS_REA_NU_ADDED, $id);
                    if (($usr_pg = pg_query($bdb->dbconn->db(), $usr_sql)) == FALSE) {
                        log_crit(sprintf("Delete of user %d failed", $id));
                        break;
                    }

                    $status .= sprintf("User %s removed: SUCCESS<br>", eschtml($usr_obj->login));
                    umgmt_log("newuser-delete", $usr_obj->login);
                    $bdb->transaction('COMMIT');
                    $res = TRUE;
                } while(FALSE);
                if ($res == FALSE) {
                    $status .= sprintf("Error occurred during delete action<br>");
                    if ($is_trans)
                        $bdb->transaction('ROLLBACK');
                    break;
                }
            }
        } // else if ($action == "delete") {

        if ($is_post)
            umgmt_result_redirect($status);

        do {
            if (($bdb = BriskDB::create()) == FALSE) {
                log_crit("stat-day: database connection failed");
                break;
            }

            // retrieve list added users
            $usr_sql = sprintf("
SELECT usr.*, guar.login AS guar_login
     FROM %susers_vis AS usr
     JOIN %susers AS guar ON guar.code = usr.guar_code
     WHERE usr.type & (CAST (X'%x' as integer)) = (CAST (X'%x' as integer))
         AND usr.disa_reas = %d ORDER BY usr.lintm;",
                               $G_dbpfx, $G_dbpfx,
                               USER_FLAG_TY_DISABLE, USER_FLAG_TY_DISABLE,
                               USER_DIS_REA_NU_ADDED);
            if (($usr_pg = pg_query($bdb->dbconn->db(), $usr_sql)) == FALSE) {
                log_crit("stat-day: select from tournaments failed");
                break;
            }
            $usr_n = pg_num_rows($usr_pg);
            $tab_lines = "<tr><th></th><th>User</th><th>Guar</th><th>Date</th></tr>";
            for ($i = 0 ; $i < $usr_n ; $i++) {
                $usr_obj = pg_fetch_object($usr_pg, $i);

                $tab_lines .= sprintf("<tr><td><input name=\"f_newuser%d\" type=\"checkbox\" %s></td><td>%s</td><td>%s</td><td>%s</td></tr>\n",
                                      $usr_obj->code, ($check_all ? "CHECKED" : ""),
                                      eschtml($usr_obj->login), eschtml($usr_obj->guar_login), $usr_obj->lintm);
            }


            ?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>Brisk: new imported users management.</title>
     <?php echo "$s_style"; ?>
</head>
<body>
<h2> New imported users management.</h2>
     <?php if ($status != "") { echo "$status"; } ?>
<form action="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>" method="POST" <?php echo umgmt_onsubmit_checked(); ?>>
<?php echo umgmt_token_field(); ?>
<table class="the_tab">
<?php
     echo $tab_lines;
?>
</table>
<input type="submit" name="f_accept" value="Newuser Accept">
<input type="submit" name="f_delete" value="Newuser Delete">
</form>
</body>
</html>
<?php
           exit;
        } while(FALSE);
        printf("Some error occurred during newuser visualization\n");
        exit;
    }

    if (isset($_GET['do']) && $_GET['do'] == 'mailed') {
        if (isset($_POST['f_resend'])) {
            $action = "resend";
        }
        else {
            $action = "show";
        }

        if ($action == "resend") {
            foreach($_POST as $key => $value) {
                if (substr($key, 0, 9) != "f_newuser")
                    continue;

                $id = (int)substr($key, 9);
                if ($id <= 0)
                    continue;

                $is_trans = FALSE;
                $res = FALSE;
                do {
                    if (($bdb = BriskDB::create()) == FALSE) {
                        $status .= "1<br>";
                        break;
                    }
                    /* nothing to change here: booked only not to send the same
                       mail twice if two administrators ask for it together */
                    if (($busy = umgmt_book($bdb, $id, "")) != "") {
                        $status .= $busy;
                        continue 2;
                    }
                    $is_trans = TRUE;
                    // retrieve list added users
                    $mai_sql = sprintf("
SELECT mail.*, usr.email AS email, usr.login AS login
     FROM %susers AS usr
     JOIN %smails AS mail ON mail.ucode = usr.code
     WHERE mail.ucode = %d AND mail.type = %d",
                                       $G_dbpfx, $G_dbpfx, $id, MAIL_TYP_CHECK);
                    if (($mai_pg = pg_query($bdb->dbconn->db(), $mai_sql)) == FALSE) {
                        log_crit("retrieve mail failed");
                        $status .= "2<br>";
                        break;
                    }
                    $mai_n = pg_num_rows($mai_pg);
                    if ($mai_n != 1) {
                        $status .= sprintf("Inconsistency for code %d, returned %d records, skipped.<br>",
                                          $id, $mai_n);
                        break;
                    }
                    $mai_obj = pg_fetch_object($mai_pg, 0);
                    $mail = MailDBItem::MailDBItemFromRecord($mai_obj);

                    if (umgmt_mail("mailed-resend", $mai_obj, $mail->subj, $mail->body_txt, $mail->body_htm) == FALSE) {
                        // mail error
                        $status .= sprintf("Send mail failed for %s<br>\n", eschtml($mai_obj->login));
                        break;
                    }
                    $status .= sprintf("Mail sent again to %s: SUCCESS<br>", eschtml($mai_obj->login));
                    umgmt_log("mailed-resend", $mai_obj->login);
                    $res = TRUE;
                } while(FALSE);
                if ($is_trans)
                    $bdb->transaction('ROLLBACK'); // only the booking to end
                if ($res == FALSE) {
                    $status .= sprintf("Error occurred during resend action<br>");
                    break;
                }
            } // foreach
        }

        if ($is_post)
            umgmt_result_redirect($status);

        do {
            if (($bdb = BriskDB::create()) == FALSE) {
                log_crit("stat-day: database connection failed");
                break;
            }

            // retrieve list added users
            $usr_sql = sprintf("
SELECT usr.*, guar.login AS guar_login
     FROM %susers_vis AS usr
     JOIN %susers AS guar ON guar.code = usr.guar_code
     WHERE usr.type & (CAST (X'%x' as integer)) = (CAST (X'%x' as integer))
         AND usr.disa_reas = %d ORDER BY usr.lintm;",
                               $G_dbpfx, $G_dbpfx,
                               USER_FLAG_TY_DISABLE, USER_FLAG_TY_DISABLE,
                               USER_DIS_REA_NU_MAILED);
            if (($usr_pg = pg_query($bdb->dbconn->db(), $usr_sql)) == FALSE) {
                log_crit("stat-day: select from tournaments failed");
                break;
            }
            $usr_n = pg_num_rows($usr_pg);
            $tab_lines = "<tr><th></th><th>User</th><th>Guar</th><th>Date</th></tr>";
            for ($i = 0 ; $i < $usr_n ; $i++) {
                $usr_obj = pg_fetch_object($usr_pg, $i);

                $tab_lines .= sprintf("<tr><td><input name=\"f_newuser%d\" type=\"checkbox\" %s></td><td>%s</td><td>%s</td><td>%s</td></tr>\n",
                                      $usr_obj->code, ($check_all ? "CHECKED" : ""),
                                      eschtml($usr_obj->login), eschtml($usr_obj->guar_login), $usr_obj->lintm);
            }
            ?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>Brisk: new mailed users management.</title>
     <?php echo "$s_style"; ?>
</head>
<body>
<h2> New mailed users management.</h2>
     <?php if ($status != "") { echo "$status"; } ?>
<form action="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>" method="POST" <?php echo umgmt_onsubmit_checked(); ?>>
<?php echo umgmt_token_field(); ?>
<table class="the_tab">
<?php
     echo $tab_lines;
?>
</table>
<input type="submit" name="f_resend" value="Mailed Resend">
</form>
</body>
</html>
<?php
           exit;
        } while(FALSE);
        printf("Some error occurred during newuser visualization\n");
        exit;
    }
    else { // if ($_GET['do'] ...
        /* the buttons at the right of a row: the same action, on that player only */
        if (isset($_POST['f_row']) && preg_match('/^(accept|refuse|delete|ban)_([0-9]+)$/', $_POST['f_row'], $row_match)) {
            foreach (array_keys($_POST) as $key) {
                if (substr($key, 0, 9) == "f_newuser")
                    unset($_POST[$key]);
            }
            unset($_POST['f_accept'], $_POST['f_refuse'], $_POST['f_delete'], $_POST['f_ban']);
            $_POST['f_newuser'.$row_match[2]] = "on";
            $_POST['f_'.$row_match[1]] = "1";
        }
        if (isset($_POST['f_accept'])) {
            $action = "accept";
        }
        else if (isset($_POST['f_refuse'])) {
            $action = "refuse";
        }
        else if (isset($_POST['f_delete']) && umgmt_admin_only($flags, $status)) {
            $action = "delete";
        }
        else if (isset($_POST['f_ban'])) {
            $action = "ban";
        }
        else {
            $action = "show";
        }

        /* the results of an action are shown above the list, which comes
           back at once: no page with no way out, nothing that moves by itself */
        ob_start();
        if ($action == "accept") {
            if (($bdb = BriskDB::create()) == FALSE) {
                log_crit("stat-day: database connection failed");
                /* php8: there used to be a "break" outside any loop or switch here.
                   On php5 it was a runtime fatal (the script died if the db did
                   not answer); since php7 it is a compile time fatal, so the
                   whole of usermgmt.php was not even loaded any more.
                   The block ends with exit anyway (see the foreach below). */
                exit;
            }

            foreach($_POST as $key => $value) {
                if (substr($key, 0, 9) != "f_newuser")
                    continue;

                $id = (int)substr($key, 9);
                if ($id <= 0)
                    continue;
                $row_login = umgmt_row_login($id);
                $row_ver = umgmt_row_ver($id);

                if (($busy = umgmt_book($bdb, $id, $row_login)) != "") {
                    echo $busy;
                    continue;
                }

                // retrieve the user, if it still waits with the login and the request shown in the form
                $usr_sql = sprintf("
SELECT usr.*, guar.login AS guar_login
     FROM %susers_vis AS usr
     JOIN %susers AS guar ON guar.code = usr.guar_code
     WHERE usr.disa_reas = %d AND usr.code = %d AND usr.login = '%s' AND usr.nick_req_ver = %d;",
                                   $G_dbpfx, $G_dbpfx,
                                   USER_DIS_REA_NU_TOBECHK, $id, escsql($row_login), $row_ver);
                if (($usr_pg = pg_query($bdb->dbconn->db(), $usr_sql)) == FALSE) {
                    log_crit("stat-day: select from tournaments failed");
                    $bdb->transaction('ROLLBACK');
                    break;
                }
                if (pg_num_rows($usr_pg) != 1) {
                    $bdb->transaction('ROLLBACK');
                    echo umgmt_not_waiting($id, $row_login);
                    continue;
                }
                $usr_obj = pg_fetch_object($usr_pg, 0);

                /* new signup: the account already works, with the chosen nickname
                   as login; approved, the temporary nickname and the "*" go away
                   and the others see the login */
                if ($usr_obj->nick_tmp !== NULL) {
                    $subj = "Brisk: nickname approvato";
                    $body_txt = sprintf('Ciao, sono l\' amministratore del sito di Brisk.

Il nickname \'%s\' che hai scelto è stato approvato:
da adesso tutti ti vedranno con questo nome
(il nome provvisorio \'%s\' non vale più).
Continui a entrare con \'%s\' e la tua solita password.

Saluti e buone partite, mop.', $usr_obj->login, $usr_obj->nick_tmp, $usr_obj->login);
                    $body_htm = sprintf('Ciao, sono l\' amministratore del sito di Brisk.<br><br>
Il nickname <b>\'%s\'</b> che hai scelto è stato approvato:<br>
da adesso tutti ti vedono con questo nome
(il nome provvisorio \'%s\' non vale più).<br>
Continui a entrare con <b>\'%s\'</b> e la tua solita password.<br><br>
Saluti e buone partite, mop.<br>', eschtml($usr_obj->login), eschtml($usr_obj->nick_tmp), eschtml($usr_obj->login));
                    if (umgmt_mail("accept-nick", $usr_obj, $subj, $body_txt, $body_htm) == FALSE) {
                        $bdb->transaction('ROLLBACK');
                        echo umgmt_result('mg_nomail', $usr_obj->code, $usr_obj->login);
                        continue;
                    }
                    if ($bdb->user_nick_approve($usr_obj->code, $usr_obj->login, $row_ver) == FALSE
                        || $bdb->transaction('COMMIT') == FALSE) {
                        echo umgmt_not_saved($bdb, "accept-nick", $usr_obj);
                        continue;
                    }
                    printf("%s<br>\n", eschtml(sprintf(umgmt_txt('mg_approved'), $usr_obj->login, $usr_obj->nick_tmp)));
                    umgmt_log("accept-nick", $usr_obj->nick_tmp . " -> " . $usr_obj->login);
                    continue;
                }
                /* an account in an unexpected state is not touched, and gets no mail */
                if (($usr_obj->type & USER_FLAG_TY_DISABLE) == 0) {
                    $bdb->transaction('ROLLBACK');
                    printf("%s is not waiting for acceptance (unexpected state), skipped<br>\n",
                           eschtml($usr_obj->login));
                    continue;
                }
                $passwd = passwd_gen();

                // send mail
                $subj = $mlang_umgmt['nu_psubj'][$G_lang];
                $body_txt = sprintf($mlang_umgmt['nu_ptext'][$G_lang],
                                    $usr_obj->login, $passwd);
                $body_htm = sprintf($mlang_umgmt['nu_phtml'][$G_lang],
                                    $usr_obj->login, $passwd);
                if (umgmt_mail("accept", $usr_obj, $subj, $body_txt, $body_htm) == FALSE) {
                    $bdb->transaction('ROLLBACK');
                    echo umgmt_result('mg_nomail', $usr_obj->code, $usr_obj->login);
                    continue;
                }

                /* the state first and the password after: the password changes only
                   if the account was in the expected state */
                if ($bdb->user_update_flag_ty($usr_obj->code, USER_FLAG_TY_DISABLE,
                                              TRUE, USER_DIS_REA_NU_TOBECHK,
                                              FALSE, USER_DIS_REA_NONE) == FALSE
                    || $bdb->user_update_passwd($usr_obj->code, $passwd) == FALSE
                    || $bdb->user_update_login_time($usr_obj->code, 0) == FALSE
                    || $bdb->transaction('COMMIT') == FALSE) {
                    echo umgmt_not_saved($bdb, "accept", $usr_obj);
                    continue;
                }
                echo umgmt_result('mg_accepted', $usr_obj->code, $usr_obj->login);
                umgmt_log("accept", $usr_obj->login);
            }
        }
        else if ($action == "refuse" || $action == "delete") {
            foreach($_POST as $key => $value) {
                if (substr($key, 0, 9) != "f_newuser")
                    continue;

                $id = (int)substr($key, 9);
                if ($id <= 0)
                    continue;
                $row_login = umgmt_row_login($id);
                $row_ver = umgmt_row_ver($id);

                // check existence of username or email
                $is_trans = FALSE;
                $res = FALSE;
                do {
                    if (($bdb = BriskDB::create()) == FALSE)
                        break;

                    if (($busy = umgmt_book($bdb, $id, $row_login)) != "") {
                        $status .= $busy;
                        continue 2;
                    }
                    $is_trans = TRUE;

                    // retrieve list added users
                    $usr_sql = sprintf("
SELECT usr.*, guar.login AS guar_login
     FROM %susers_vis AS usr
     JOIN %susers AS guar ON guar.code = usr.guar_code
     WHERE usr.disa_reas = %d AND usr.code = %d AND usr.login = '%s' AND usr.nick_req_ver = %d;",
                               $G_dbpfx, $G_dbpfx,
                                       USER_DIS_REA_NU_TOBECHK, $id, escsql($row_login), $row_ver);


                    if (($usr_pg = pg_query($bdb->dbconn->db(), $usr_sql)) == FALSE) {
                        log_crit("stat-day: select from tournaments failed");
                        break;
                    }
                    if (pg_num_rows($usr_pg) != 1) {
                        /* already done, or the player has another nickname now: the
                           other rows go on */
                        $bdb->transaction('ROLLBACK');
                        $status .= umgmt_not_waiting($id, $row_login);
                        continue 2;
                    }

                    $usr_obj = pg_fetch_object($usr_pg, 0);

                    /* refuse: only a new signup has a nickname to refuse */
                    if ($action == "refuse" && $usr_obj->nick_tmp === NULL) {
                        $bdb->transaction('ROLLBACK');
                        $status .= eschtml(sprintf(umgmt_txt('mg_no_tmp'), $usr_obj->login)) . "<br>";
                        $res = TRUE;
                        break;
                    }

                    /* new signup: the account stays with its temporary nickname, only
                       the chosen one (the login) is refused; the player can ask
                       another one from nickreq.php */
                    if ($action == "refuse") {
                        /* the player keeps entering with the refused nickname, that
                           nobody else can take, until he asks another one from
                           nickreq.php */
                        /* the reason written by the moderator goes to the player */
                        $reason = trim(isset($_POST['f_reason']) ? (string)$_POST['f_reason'] : "");
                        /* the reason is optional: with none the e-mail is the usual one */
                        $reason = mb_substr($reason, 0, 60);
                        $reason_txt = ($reason != "" ? "Motivo: " . $reason . "\n" : "");
                        $reason_htm = ($reason != "" ? "Motivo: " . eschtml($reason) . "<br>\n" : "");
                        $nick_page = sprintf("%s://%s/%s/nickreq.php?n=%s", $G_proto, $G_domain, $G_webbase, rawurlencode($usr_obj->login));
                        $subj = "Brisk: nickname rifiutato";
                        $body_txt = sprintf('Ciao, sono l\' amministratore del sito di Brisk.

Il nickname \'%s\' che hai chiesto non ha superato la verifica manuale.
%sProponine un altro qui: <%s>
Fino ad allora entri ancora con quel nome e nel gioco ti vedono come \'%s\'.

Saluti e buone partite, mop.', $usr_obj->login, $reason_txt, $nick_page, $usr_obj->nick_tmp);
                        $body_htm = sprintf('Ciao, sono l\' amministratore del sito di Brisk.<br><br>
Il nickname \'%s\' che hai chiesto non ha superato la verifica manuale.<br>
%sProponine un altro qui:<br>%s<br>
Fino ad allora entri ancora con quel nome e nel gioco ti vedono come \'%s\'.<br><br>
Saluti e buone partite, mop.<br>', eschtml($usr_obj->login), $reason_htm, eschtml($nick_page), eschtml($usr_obj->nick_tmp));
                        if (umgmt_mail("refuse-nick", $usr_obj, $subj, $body_txt, $body_htm) == FALSE) {
                            $bdb->transaction('ROLLBACK');
                            $status .= umgmt_result('mg_nomail', $usr_obj->code, $usr_obj->login);
                            continue 2;
                        }
                        /* the refused request stays (the player still enters with it)
                           but it is marked, so nobody accepts it by mistake */
                        if (($upd_pg = $bdb->query(sprintf("UPDATE %susers SET disa_reas = %d WHERE code = %d AND disa_reas = %d AND login = '%s' AND nick_req_ver = %d;",
                                                           $G_dbpfx, USER_DIS_REA_NU_NICKREF, $usr_obj->code,
                                                           USER_DIS_REA_NU_TOBECHK, escsql($usr_obj->login), $row_ver))) == FALSE
                            || pg_affected_rows($upd_pg) != 1
                            || $bdb->transaction('COMMIT') == FALSE) {
                            $status .= umgmt_not_saved($bdb, "refuse-nick", $usr_obj);
                            continue 2;
                        }
                        umgmt_log("refuse-nick", $usr_obj->login . " (" . $usr_obj->nick_tmp . ") " . str_replace(array("|", "\n", "\r"), " ", $reason));
                        $res = TRUE;
                        break;
                    }

                    // FIXME: add to index_wr.php strings
                    $subj = sprintf("Brisk: nickname %s rifiutato", $usr_obj->login);
                    // the same for both cases:
                    //  if (($usr_obj->type & USER_FLAG_TY_APPR) == USER_FLAG_TY_APPR) {
                        $body_txt = sprintf('Ciao, sono l\' amministratore del sito di Brisk.

Ti volevo segnalare che il nickname \'%s\' con cui ti volevi registrare
non ha superato la fase di verifica manuale; il motivo può essere
la sua illeggibilità per gli altri utenti o il contenuto poco ortodosso
o troppo aggressivo o ci sono troppe cifre consecutive o qualcosa del genere.

La procedura di registrazione va ripetuta.

Saluti e buone partite, mop.', $usr_obj->login);

                        $body_htm = sprintf('Ciao, sono l\' amministratore del sito di Brisk.<br><br>
Ti volevo segnalare che il nickname \'%s\' con cui ti volevi registrare
non ha superato la fase di verifica manuale; il motivo può essere
la sua illeggibilità per gli altri utenti o il contenuto poco ortodosso
o troppo aggressivo o ci sono troppe cifre consecutive o qualcosa del genere.<br><br>
La procedura di registrazione va ripetuta.<br><br>
Saluti e buone partite, mop.', $usr_obj->login);
                    /* } */
                    /* else { */
                    /*     $body_txt = sprintf($mlang_indwr['nu_mtext'][$G_lang], */
                    /*                         $usr_obj->guar_login, $usr_obj->login, $confirm_page); */
                    /*     $body_htm = sprintf($mlang_indwr['nu_mhtml'][$G_lang], */
                    /*                         $usr_obj->guar_login, $usr_obj->login, $confirm_page); */
                    /* } */

                    if (umgmt_mail("delete", $usr_obj, $subj, $body_txt, $body_htm) == FALSE) {
                        $bdb->transaction('ROLLBACK');
                        $status .= umgmt_result('mg_nomail', $usr_obj->code, $usr_obj->login);
                        continue 2;
                    }
                    /* only if it still waits as the form showed it */
                    $del_sql = sprintf("DELETE FROM %susers WHERE code = %d AND disa_reas = %d AND login = '%s' AND nick_req_ver = %d;",
                                       $G_dbpfx, $usr_obj->code, USER_DIS_REA_NU_TOBECHK, escsql($usr_obj->login), $row_ver);
                    if (($del_pg = pg_query($bdb->dbconn->db(), $del_sql)) == FALSE
                        || pg_affected_rows($del_pg) != 1
                        || $bdb->transaction('COMMIT') == FALSE) {
                        $status .= umgmt_not_saved($bdb, "delete", $usr_obj);
                        continue 2;
                    }
                    $status .= sprintf("user delete for %s: SUCCESS<br>", eschtml($usr_obj->login));
                    umgmt_log("delete", $usr_obj->login);
                    $res = TRUE;
                } while(FALSE);
                if ($res == FALSE) {
                    $status .= sprintf("Error occurred during accept action<br>");
                    if ($is_trans)
                        $bdb->transaction('ROLLBACK');
                    break;
                }
                if ($action == "delete")
                    printf("Registration %s for login %s deleted<br>\n", $usr_obj->code, eschtml($usr_obj->login));
                else if ($usr_obj->nick_tmp !== NULL)
                    printf("%s<br>\n", eschtml(sprintf(umgmt_txt('mg_refused_ok'), $usr_obj->login, $usr_obj->nick_tmp)));
            }
        }
        else if ($action == "ban") {
            /* refuse and block (offensive nickname): the account is not deleted
               but disabled as banned, so its e-mail cannot sign up again
               (mail_is_used()) and "password dimenticata" ignores it */
            if (($bdb = BriskDB::create()) == FALSE) {
                log_crit("usermgmt: database connection failed");
                exit;
            }
            foreach($_POST as $key => $value) {
                if (substr($key, 0, 9) != "f_newuser")
                    continue;

                $user_code = (int)substr($key, 9);
                if ($user_code <= 0)
                    continue;

                /* no mail here, but one about this account may be on its way */
                if (($busy = umgmt_book($bdb, $user_code, umgmt_row_login($user_code))) != "") {
                    echo $busy;
                    continue;
                }
                $usr_sql = sprintf("SELECT usr.* FROM %susers_vis AS usr
                                        WHERE usr.disa_reas IN (%d, %d) AND usr.code = %d;",
                                   $G_dbpfx, USER_DIS_REA_NU_TOBECHK, USER_DIS_REA_NU_NICKREF, $user_code);
                if (($usr_pg = pg_query($bdb->dbconn->db(), $usr_sql)) == FALSE
                    || pg_num_rows($usr_pg) != 1) {
                    $bdb->transaction('ROLLBACK');
                    printf("Inconsistency for code %d, skipped<br>\n", $user_code);
                    continue;
                }
                $usr_obj = pg_fetch_object($usr_pg, 0);
                /* a new signup plays with its temporary nickname, so it is enabled */
                $is_on = (($usr_obj->type & USER_FLAG_TY_DISABLE) == USER_FLAG_TY_DISABLE);
                if ($bdb->user_update_flag_ty($usr_obj->code, USER_FLAG_TY_DISABLE,
                                              $is_on, (int)$usr_obj->disa_reas,
                                              TRUE, USER_DIS_REA_BANNED) == FALSE
                    || $bdb->transaction('COMMIT') == FALSE) {
                    $bdb->transaction('ROLLBACK');
                    printf("Block of %s failed<br>\n", eschtml($usr_obj->login));
                    continue;
                }
                umgmt_log("ban", $usr_obj->login . " (" . (string)$usr_obj->nick_tmp . ") " . $usr_obj->email);
                printf("%s<br>\n", eschtml(sprintf(umgmt_txt('mg_banned'),
                                                   $usr_obj->login . ($usr_obj->nick_tmp ? " (" . $usr_obj->nick_tmp . ")" : ""))));
            }
        }
        $status .= ob_get_clean();
        if ($is_post)
            umgmt_result_redirect($status);
        {
            do {
            if (($bdb = BriskDB::create()) == FALSE) {
                log_crit("stat-day: database connection failed");
                break;
            }

            // retrieve list of active tournaments
            $usr_sql = sprintf("
SELECT usr.*, guar.login AS guar_login
     FROM %susers_vis AS usr
     JOIN %susers AS guar ON guar.code = usr.guar_code
     WHERE usr.disa_reas IN (%d, %d) ORDER BY usr.lintm;",
                               $G_dbpfx, $G_dbpfx,
                               USER_DIS_REA_NU_TOBECHK, USER_DIS_REA_NU_NICKREF);
            if (($usr_pg = pg_query($bdb->dbconn->db(), $usr_sql)) == FALSE) {
                log_crit("stat-day: select from tournaments failed");
                break;
            }

            $usr_n = pg_num_rows($usr_pg);
            $tab_lines = sprintf("<tr><th></th><th>%s</th><th>%s</th><th>%s</th><th>%s</th><th>%s</th><th>%s</th><th></th></tr>",
                                 umgmt_txt('mg_th_account'), umgmt_txt('mg_th_nicktmp'), umgmt_txt('mg_th_email'),
                                 umgmt_txt('mg_th_guar'), umgmt_txt('mg_th_appr'), umgmt_txt('mg_th_date'));
            for ($i = 0 ; $i < $usr_n ; $i++) {
                $usr_obj = pg_fetch_object($usr_pg, $i);
                /* a moderator sees only the domain of the e-mail: enough to spot
                   the odd ones, without the address of the player */
                $email = $usr_obj->email;
                if (!($flags & USER_FLAG_TY_ADMIN))
                    $email = (($at_pos = strrpos($email, "@")) === FALSE ? "..." : "..." . substr($email, $at_pos));
                $is_ref = ($usr_obj->disa_reas == USER_DIS_REA_NU_NICKREF);
                /* the buttons of a row name the player: one tap must not act on the wrong one */
                $btn_accept = sprintf("<button type=\"submit\" name=\"f_row\" value=\"accept_%d\" onclick=\"return confirm(%s);\">%s</button>",
                                      $usr_obj->code,
                                      htmlspecialchars(json_encode(sprintf(umgmt_txt('mg_accept_ask'), $usr_obj->login)), ENT_QUOTES),
                                      eschtml(umgmt_txt('mg_accept')));
                $btn_refuse = sprintf("<button type=\"submit\" name=\"f_row\" value=\"refuse_%d\" onclick=\"return umgmt_reason(this.form, %s);\">%s</button>",
                                      $usr_obj->code,
                                      htmlspecialchars(json_encode(sprintf(umgmt_txt('mg_reason_one'), $usr_obj->login)), ENT_QUOTES),
                                      eschtml(umgmt_txt('mg_refuse')));
                $btn_delete = sprintf("<button type=\"submit\" name=\"f_row\" value=\"delete_%d\">%s</button>",
                                      $usr_obj->code, eschtml(umgmt_txt('mg_delete')));
                $btn_ban = sprintf("<button type=\"submit\" name=\"f_row\" value=\"ban_%d\" onclick=\"return confirm(%s);\">%s</button>",
                                   $usr_obj->code,
                                   htmlspecialchars(json_encode(sprintf(umgmt_txt('mg_ban_ask'), $usr_obj->login)), ENT_QUOTES),
                                   eschtml(umgmt_txt('mg_ban')));
                /* the administrator works from the PC and asked for no confirmations:
                   they stay for the moderators only */
                if ($flags & USER_FLAG_TY_ADMIN) {
                    $btn_accept = preg_replace('/ onclick="return confirm\([^"]*\);"/', '', $btn_accept);
                    $btn_ban = preg_replace('/ onclick="return confirm\([^"]*\);"/', '', $btn_ban);
                }
                if ($is_ref) {
                    /* refused nickname: nothing to accept until the player asks another one */
                    $row_btns = $btn_ban;
                }
                else {
                    /* refuse: only a new signup has a nickname to refuse; delete:
                       the administrator only */
                    $row_btns = $btn_accept
                        . ($usr_obj->nick_tmp !== NULL ? " " . $btn_refuse : "")
                        . (($flags & USER_FLAG_TY_ADMIN) ? " " . $btn_delete : "")
                        . " " . $btn_ban;
                }

                /* the name the moderator is looking at and its request, see
                   umgmt_row_login() and umgmt_row_ver() */
                $row_login = sprintf("<input type=\"hidden\" name=\"f_login[%d]\" value=\"%s\">"
                                     . "<input type=\"hidden\" name=\"f_ver[%d]\" value=\"%d\">",
                                     $usr_obj->code, htmlspecialchars($usr_obj->login, ENT_QUOTES),
                                     $usr_obj->code, (int)$usr_obj->nick_req_ver);

                $tab_lines .= sprintf("<tr%s><td>%s</td><td>%s</td><td>%s</td><td class=\"email\">%s</td><td>%s</td><td>%s</td><td>%s</td><td>%s</td></tr>\n",
                                      ($is_ref ? " style=\"color: #888;\"" : ""),
                                      ($is_ref ? "" : sprintf("<input name=\"f_newuser%d\" type=\"checkbox\"%s %s>",
                                                               $usr_obj->code,
                                                               ($usr_obj->nick_tmp !== NULL ? " data-tmp=\"1\"" : ""),
                                                               ($check_all ? "CHECKED" : "")) . $row_login),
                                      ($is_ref ? "<s>" . eschtml($usr_obj->login) . "</s><br><small>" . eschtml(umgmt_txt('mg_refused')) . "</small>"
                                       : eschtml($usr_obj->login)),
                                      ($usr_obj->nick_tmp !== NULL ? eschtml($usr_obj->nick_tmp) . "*" : ""),
                                      eschtml($email), eschtml($usr_obj->guar_login),
                                      eschtml(umgmt_txt($usr_obj->type & USER_FLAG_TY_APPR ? 'mg_yes' : 'mg_no')),
                                      date(umgmt_txt('mg_date_fmt'), strtotime($usr_obj->lintm)), $row_btns);
            }
            ?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title><?php echo eschtml(umgmt_txt('mg_title')); ?></title>
     <?php echo "$s_style"; ?>
</head>
     <body>
     <h2><?php echo eschtml(umgmt_txt('mg_head')); ?></h2>
     <?php echo $who_line; ?>
     <?php if ($status != "") { ?>
     <div class="result"><b><?php echo eschtml(umgmt_txt('mg_result')); ?></b><br><?php echo $status; ?><br><a href="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>"><?php echo eschtml(umgmt_txt('mg_back')); ?></a></div>
     <?php } ?>
     <form action="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>" method="POST">
     <?php echo umgmt_token_field(); ?>
     <input type="hidden" name="f_reason" value="">
     <table class="the_tab">
     <?php
     echo $tab_lines;
            ?>
            </table>
                  <script>
                  /* the buttons at the bottom act on the checked rows: say how many */
                  /* confirmations and the question of the reason: for the moderators only */
                  var umgmt_ask = <?php echo (($flags & USER_FLAG_TY_ADMIN) ? "false" : "true"); ?>;
                  function umgmt_n_checked() {
                      return document.querySelectorAll('input[type=checkbox][name^=f_newuser]:checked').length;
                  }
                  /* the reason of a refused nickname: optional, if written it goes in the e-mail to the player */
                  function umgmt_reason(form, ask) {
                      var reason = '';

                      if (!umgmt_ask) {
                          return true;
                      }

                      /* the buttons at the bottom: a reason only if a new signup is checked,
                         the others have no nickname to refuse */
                      if (!ask && document.querySelectorAll('input[type=checkbox][name^=f_newuser][data-tmp]:checked').length == 0) {
                          return true;
                      }

                      /* a short reason: the window of the browser shows one line only */
                      while (true) {
                          reason = prompt(ask || <?php echo json_encode(umgmt_txt('mg_reason_ask')); ?>, reason);
                          if (reason === null) {
                              return false;
                          }
                          reason = reason.trim();
                          if (reason.length <= 60) {
                              break;
                          }
                          alert(<?php echo json_encode(umgmt_txt('mg_reason_long')); ?>);
                      }
                      form.elements['f_reason'].value = reason;
                      return true;
                  }
                  function umgmt_bulk(question) {
                      var checked = umgmt_n_checked();

                      if (checked == 0) {
                          alert(<?php echo json_encode(umgmt_txt('mg_none')); ?>);
                          return false;
                      }
                      if (!umgmt_ask) {
                          return true;
                      }
                      return confirm(question.replace('%n', checked));
                  }
                  /* refuse and block more than one player at once: the list of the
                     names, and a sentence to write instead of a click */
                  function umgmt_ban(question) {
                      var boxes = document.querySelectorAll('input[type=checkbox][name^=f_newuser]:checked');
                      var word = <?php echo json_encode(umgmt_txt('mg_ban_word')); ?>;
                      var names = [], answer, i;

                      if (!umgmt_ask || boxes.length < 2) {
                          return umgmt_bulk(question);
                      }
                      for (i = 0 ; i < boxes.length ; i++) {
                          names.push(boxes[i].closest('tr').cells[1].textContent);
                      }
                      answer = prompt(<?php echo json_encode(umgmt_txt('mg_ban_sure')); ?>.replace('%n', boxes.length)
                                      .replace('%s', names.join(', ')).replace('%w', word), '');
                      return (answer !== null && answer.trim().toLowerCase() == word.toLowerCase());
                  }
                  </script>
                  <?php echo eschtml(umgmt_txt('mg_checked')); ?>
                  <input type="submit" name="f_accept" value="<?php echo eschtml(umgmt_txt('mg_accept')); ?>"
                         onclick="return umgmt_bulk(<?php echo htmlspecialchars(json_encode(umgmt_txt('mg_bulk_accept')), ENT_QUOTES); ?>);">
                  <input type="submit" name="f_refuse" value="<?php echo eschtml(umgmt_txt('mg_refuse')); ?>"
                         onclick="return umgmt_bulk(<?php echo htmlspecialchars(json_encode(umgmt_txt('mg_bulk_refuse')), ENT_QUOTES); ?>) && umgmt_reason(this.form);">
                  <?php if ($flags & USER_FLAG_TY_ADMIN) { ?>
                  <input type="submit" name="f_delete" value="<?php echo eschtml(umgmt_txt('mg_delete')); ?>"
                         onclick="return umgmt_bulk(<?php echo htmlspecialchars(json_encode(umgmt_txt('mg_bulk_delete')), ENT_QUOTES); ?>);">
                  <?php } ?>
                  <input type="submit" name="f_ban" value="<?php echo eschtml(umgmt_txt('mg_ban')); ?>"
                         onclick="return umgmt_ban(<?php echo htmlspecialchars(json_encode(umgmt_txt('mg_bulk_ban')), ENT_QUOTES); ?>);">
                  </form>
                  </body>
                  </html>
                  <?php
                  } while(FALSE);
        } // else of if ($action ...
    } // else of if ($do ...
}

main();

?>

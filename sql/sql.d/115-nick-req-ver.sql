--
--  Easy signup: the version of the nickname request, to tell apart two
--  requests of the same account with the same name (refused "pippo",
--  then "pluto", then "pippo" again). It grows every time the player asks
--  another nickname (user_login_change() in Obj/dbase_pgsql.phh); every
--  row of the list of usermgmt.php sends it, and accept, refuse and delete
--  act only if it is still the same, so an old page does nothing.
--  It is in users and not in users_nicktmp: that row is deleted and the
--  counter would start again, and the accounts of the old signup do not
--  have one.
--
ALTER TABLE #PFX#users DROP COLUMN IF EXISTS nick_req_ver;
ALTER TABLE #PFX#users ADD COLUMN IF NOT EXISTS nick_req_ver integer DEFAULT 0 NOT NULL;

--
--  users_vis (100-nick-request.sql) has the columns of users as they were
--  when it was made: it is made again, with the same definition, to show
--  the new column. CREATE OR REPLACE VIEW cannot do it, the column comes
--  before nick_tmp. One transaction, so the pages never miss the view.
--
BEGIN;
DROP VIEW IF EXISTS #PFX#users_vis; --MF
DROP VIEW IF EXISTS #PFX#users_vis;
CREATE VIEW #PFX#users_vis AS
    SELECT u.*, t.nick AS nick_tmp, coalesce(t.nick, u.login) AS vis_login
        FROM #PFX#users AS u LEFT JOIN #PFX#users_nicktmp AS t ON t.ucode = u.code;
COMMIT;

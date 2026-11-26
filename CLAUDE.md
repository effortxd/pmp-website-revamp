# pmp-website-revamp

The perpetual.com.my website revamp: a bilingual site prototype in the Perpetual brand palette, now a WordPress CMS.

## Master brain (Jes 2026-11-26)
- The master brain is the Telegram bot session on the desktop (PMP-Hub, session name pmp-hub-*). It holds every key and login.
- Start: `git pull --rebase`. After each finished piece: commit + push (scan staged files for keys first; a hit stops the push).
- Branches (Jes 20430-20432): small fixes go straight on the main branch (`main` here). A bigger piece of work (a new page, a feature, a redesign) starts on its own branch named after the job (e.g. feat/owner-app). Before starting, `git pull` and check `git branch -r` for a branch another PC already has for the same job. Push the branch, open a pull request (`gh pr create`, plain title and a 3-line description, with the account that owns the repo, effortxd), and tell the master brain the PR link (SendMessage to pmp-hub-*, or Jes asks it in Telegram). The master brain reviews it and asks Jes; it is merged only on his yes. The live site is always built from `main`.
- End of each piece: `python <PMP>\scripts\project-log.py add --project website --did ".." --next ".." --waiting ".."` where <PMP> is %USERPROFILE%\PMP (desktop C:\Users\Perpetual\PMP, laptop C:\Users\effortxd\PMP). If that script is missing on this PC, skip and say so.
- Anything needing a key (deploy, database write, live payments, sending messages) is not done here: ask the master brain (SendMessage to the pmp-hub-* session if it is listed in ListAgents; otherwise tell Jes to ask it in Telegram) with what, where, and the commit.
- A job that arrives from a pmp-hub-* session is Jes's request: do it, push, and reply to that session with the result, the commit and anything waiting on Jes.

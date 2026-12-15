# BCSL504 deployment

Program 1: In GitHub Settings > Pages choose Deploy from a branch, main, /docs and Save. Open the URL displayed there.

Program 2: Create a Render Web Service from this repository. Select Docker runtime, leave root directory blank, choose an appropriate instance, set PORT=80 and deploy. Visit the resulting URL followed by /registration/.

Local test: php -S localhost:8000 -t public. Visit /resume/ or /registration/. Use fictional registration details only; the form does not store submissions. jQuery is loaded from the official CDN.

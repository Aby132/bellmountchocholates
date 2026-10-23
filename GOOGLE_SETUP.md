# Google Authentication Setup Guide

To make the "Sign in with Google" button work, you need to set up a project in the Google Cloud Console and get your credentials.

## 1. Create a Google Cloud Project
1. Go to [Google Cloud Console](https://console.cloud.google.com/).
2. Click the specific project dropdown at the top and select **New Project**.
3. Name it "Bell Mount Chocolates" and click **Create**.

## 2. Configure OAuth Consent Screen
1. On the left sidebar, go to **APIs & Services > OAuth consent screen**.
2. Select **External** and click **Create**.
3. Fill in:
   - **App Name**: Bell Mount Chocolates
   - **User Support Email**: (Your email)
   - **Developer Contact Info**: (Your email)
4. Click **Save and Continue** until finished (you can skip scopes for now).

## 3. Create Credentials
1. Go to **APIs & Services > Credentials**.
2. Click **+ CREATE CREDENTIALS** > **OAuth client ID**.
3. Application Type: **Web application**.
4. Name: "Bell Mount Web Client".
5. **Authorized redirect URIs**:
   - `http://localhost/bellmount/google_callback.php`
   *(Note: This must match exactly what is in your code)*.
6. Click **Create**.

## 4. Update the .env File
1. You will see a popup with your **Client ID** and **Client Secret**.
2. Open the `.env` file in your project root.
3. Paste your credentials:
   ```env
   GOOGLE_CLIENT_ID=PASTE_YOUR_ID_HERE
   GOOGLE_CLIENT_SECRET=PASTE_YOUR_SECRET_HERE
   GOOGLE_REDIRECT_URI=http://localhost/bellmount/google_callback.php
   ```

## 5. Test It
Go to `signin.php` and click "Sign in with Google". It should redirect you to Google, ask for permission, and then log you in!

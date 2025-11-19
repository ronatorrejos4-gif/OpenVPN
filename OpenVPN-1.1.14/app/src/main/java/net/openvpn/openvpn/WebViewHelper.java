package com.hotspotmonitor;

import android.annotation.SuppressLint;
import android.content.Context;
import android.os.Handler;
import android.os.Looper;
import android.util.Log;
import android.webkit.CookieManager;
import android.webkit.WebSettings;
import android.webkit.WebView;
import android.webkit.WebViewClient;

public class WebViewHelper {

    private WebView webView;
    private final Context context;

    public interface ChallengeListener {
        void onChallengeSolved(String cookie, String userAgent);
    }

    public WebViewHelper(Context context) {
        this.context = context;
    }

    @SuppressLint("SetJavaScriptEnabled")
    public void solveChallenge(String url, ChallengeListener listener) {
        new Handler(Looper.getMainLooper()).post(() -> {
            webView = new WebView(context);
            WebSettings settings = webView.getSettings();

            // Mimic a real browser
            settings.setJavaScriptEnabled(true);
            settings.setDomStorageEnabled(true);
            settings.setDatabaseEnabled(true);
            settings.setLoadsImagesAutomatically(false);

            final String userAgent = settings.getUserAgentString();

            webView.setWebViewClient(new WebViewClient() {
					@Override
					public void onPageFinished(WebView view, String finishedUrl) {
						super.onPageFinished(view, finishedUrl);
						String cookies = CookieManager.getInstance().getCookie(finishedUrl);

						Log.d("WebViewHelper", "URL: " + finishedUrl);
						Log.d("WebViewHelper", "Cookies: " + cookies);

						if (cookies != null && !cookies.isEmpty()) {
							// Pass back the cookie and the user agent
							if (listener != null) {
								listener.onChallengeSolved(cookies, userAgent);
							}

							// Clean up the WebView to release resources
							webView.destroy();
							webView = null;
						}
					}
				});
            webView.loadUrl(url);
        });
    }
}


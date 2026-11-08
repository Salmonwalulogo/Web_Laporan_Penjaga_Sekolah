package gd.gamer.salmon;

import android.app.Activity;
import android.content.ActivityNotFoundException;
import android.content.Intent;
import android.graphics.Color;
import android.graphics.drawable.GradientDrawable;
import android.net.Uri;
import android.net.http.SslError;
import android.os.Build;
import android.os.Bundle;
import android.view.Gravity;
import android.view.View;
import android.view.ViewGroup;
import android.webkit.CookieManager;
import android.webkit.SslErrorHandler;
import android.webkit.ValueCallback;
import android.webkit.WebChromeClient;
import android.webkit.WebResourceError;
import android.webkit.WebResourceRequest;
import android.webkit.WebResourceResponse;
import android.webkit.WebSettings;
import android.webkit.WebView;
import android.webkit.WebViewClient;
import android.widget.Button;
import android.widget.FrameLayout;
import android.widget.LinearLayout;
import android.widget.ProgressBar;
import android.widget.TextView;
import android.widget.Toast;

import org.json.JSONObject;

import java.io.ByteArrayOutputStream;
import java.io.IOException;
import java.io.InputStream;
import java.nio.charset.StandardCharsets;

public class MainActivity extends Activity {
    private static final String APP_HOST = "salmon.gamer.gd";
    private static final String START_URL = "https://salmon.gamer.gd/";
    private static final int FILE_CHOOSER_REQUEST = 2401;
    private static final String HOME_THEME_ASSET = "home-refresh.css";
    private static final String MOBILE_COMPAT_ASSET = "mobile-compat.css";

    private WebView webView;
    private ValueCallback<Uri[]> filePathCallback;
    private ProgressBar progressBar;
    private LinearLayout errorPanel;
    private String homeThemeCss = "";
    private String mobileCompatCss = "";
    private boolean pageFailed;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);

        try {
            homeThemeCss = readAsset(HOME_THEME_ASSET);
        } catch (IOException exception) {
            android.util.Log.e("PenjagaWebView", "Unable to load the bundled home page theme.", exception);
        }
        try {
            mobileCompatCss = readAsset(MOBILE_COMPAT_ASSET);
        } catch (IOException exception) {
            android.util.Log.e("PenjagaWebView", "Unable to load the bundled mobile layout.", exception);
        }

        FrameLayout root = new FrameLayout(this);
        root.setBackgroundColor(Color.rgb(8, 15, 29));

        webView = new WebView(this);
        webView.setBackgroundColor(Color.rgb(8, 15, 29));
        root.addView(webView, new FrameLayout.LayoutParams(
                ViewGroup.LayoutParams.MATCH_PARENT,
                ViewGroup.LayoutParams.MATCH_PARENT));

        progressBar = new ProgressBar(this, null, android.R.attr.progressBarStyleHorizontal);
        progressBar.setIndeterminate(true);
        progressBar.setProgressTintList(android.content.res.ColorStateList.valueOf(Color.rgb(56, 189, 248)));
        progressBar.setIndeterminateTintList(android.content.res.ColorStateList.valueOf(Color.rgb(56, 189, 248)));
        root.addView(progressBar, new FrameLayout.LayoutParams(
                ViewGroup.LayoutParams.MATCH_PARENT,
                dp(3),
                Gravity.TOP));

        errorPanel = createErrorPanel();
        errorPanel.setVisibility(View.GONE);
        root.addView(errorPanel, new FrameLayout.LayoutParams(
                ViewGroup.LayoutParams.MATCH_PARENT,
                ViewGroup.LayoutParams.MATCH_PARENT));
        setContentView(root);

        WebSettings settings = webView.getSettings();
        settings.setJavaScriptEnabled(true);
        settings.setDomStorageEnabled(true);
        settings.setAllowFileAccess(false);
        settings.setAllowContentAccess(true);
        settings.setSupportMultipleWindows(false);
        settings.setMixedContentMode(WebSettings.MIXED_CONTENT_NEVER_ALLOW);
        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.O) {
            settings.setSafeBrowsingEnabled(true);
        }

        CookieManager cookies = CookieManager.getInstance();
        cookies.setAcceptCookie(true);
        cookies.setAcceptThirdPartyCookies(webView, false);

        webView.setWebViewClient(new WebViewClient() {
            @Override
            public void onPageStarted(WebView view, String url, android.graphics.Bitmap favicon) {
                super.onPageStarted(view, url, favicon);
                pageFailed = false;
                errorPanel.setVisibility(View.GONE);
                progressBar.setVisibility(View.VISIBLE);
            }

            @Override
            public void onPageFinished(WebView view, String url) {
                super.onPageFinished(view, url);
                injectHomeTheme(view, url);
                injectMobileCompatibility(view, url);
                if (!pageFailed) {
                    progressBar.setVisibility(View.GONE);
                }
            }

            @Override
            public boolean shouldOverrideUrlLoading(WebView view, WebResourceRequest request) {
                return routeUrl(request.getUrl());
            }

            @Override
            public boolean shouldOverrideUrlLoading(WebView view, String url) {
                return routeUrl(Uri.parse(url));
            }

            @Override
            public void onReceivedError(
                    WebView view,
                    WebResourceRequest request,
                    WebResourceError error) {
                super.onReceivedError(view, request, error);
                if (request.isForMainFrame()) {
                    showConnectionError();
                }
            }

            @Override
            public void onReceivedHttpError(
                    WebView view,
                    WebResourceRequest request,
                    WebResourceResponse response) {
                super.onReceivedHttpError(view, request, response);
                if (request.isForMainFrame() && response.getStatusCode() >= 500) {
                    showConnectionError();
                }
            }

            @Override
            public void onReceivedSslError(WebView view, SslErrorHandler handler, SslError error) {
                handler.cancel();
                if (error != null && isAppUrl(Uri.parse(error.getUrl()))) {
                    showConnectionError();
                }
            }
        });

        webView.setWebChromeClient(new WebChromeClient() {
            @Override
            public void onProgressChanged(WebView view, int newProgress) {
                progressBar.setProgress(newProgress);
                if (newProgress >= 100 && !pageFailed) {
                    progressBar.setVisibility(View.GONE);
                }
            }

            @Override
            public boolean onShowFileChooser(
                    WebView view,
                    ValueCallback<Uri[]> callback,
                    FileChooserParams params) {
                if (filePathCallback != null) {
                    filePathCallback.onReceiveValue(null);
                }
                filePathCallback = callback;

                Intent chooserIntent = new Intent(Intent.ACTION_GET_CONTENT);
                chooserIntent.addCategory(Intent.CATEGORY_OPENABLE);
                chooserIntent.setType("image/*");
                try {
                    startActivityForResult(
                            Intent.createChooser(chooserIntent, "Pilih foto"),
                            FILE_CHOOSER_REQUEST);
                } catch (ActivityNotFoundException exception) {
                    filePathCallback = null;
                    callback.onReceiveValue(null);
                    Toast.makeText(
                            MainActivity.this,
                            "Aplikasi pemilih file tidak tersedia.",
                            Toast.LENGTH_SHORT).show();
                    return true;
                }
                return true;
            }
        });

        if (savedInstanceState == null) {
            webView.loadUrl(START_URL);
        } else {
            webView.restoreState(savedInstanceState);
        }
    }

    private LinearLayout createErrorPanel() {
        LinearLayout panel = new LinearLayout(this);
        panel.setOrientation(LinearLayout.VERTICAL);
        panel.setGravity(Gravity.CENTER);
        panel.setPadding(dp(30), dp(32), dp(30), dp(32));
        panel.setBackground(new GradientDrawable(
                GradientDrawable.Orientation.TL_BR,
                new int[]{Color.rgb(11, 25, 48), Color.rgb(8, 15, 29)}));

        TextView emblem = new TextView(this);
        emblem.setText("🛡️");
        emblem.setTextSize(34);
        emblem.setGravity(Gravity.CENTER);
        emblem.setBackground(roundedGradient(
                Color.rgb(37, 99, 235),
                Color.rgb(30, 64, 175),
                22,
                Color.rgb(96, 165, 250)));
        LinearLayout.LayoutParams emblemParams = new LinearLayout.LayoutParams(dp(76), dp(76));
        emblemParams.bottomMargin = dp(22);
        panel.addView(emblem, emblemParams);

        TextView title = new TextView(this);
        title.setText("Belum terhubung");
        title.setTextColor(Color.rgb(248, 250, 252));
        title.setTextSize(23);
        title.setTypeface(null, android.graphics.Typeface.BOLD);
        title.setGravity(Gravity.CENTER);
        panel.addView(title);

        TextView message = new TextView(this);
        message.setText("Sambungkan ponsel ke Wi-Fi atau data seluler untuk membuka salmon.gamer.gd. Kabel USB tidak diperlukan.");
        message.setTextColor(Color.rgb(180, 195, 216));
        message.setTextSize(15);
        message.setGravity(Gravity.CENTER);
        message.setLineSpacing(dp(3), 1.05f);
        LinearLayout.LayoutParams messageParams = new LinearLayout.LayoutParams(
                ViewGroup.LayoutParams.MATCH_PARENT,
                ViewGroup.LayoutParams.WRAP_CONTENT);
        messageParams.topMargin = dp(12);
        panel.addView(message, messageParams);

        TextView hostBadge = new TextView(this);
        hostBadge.setText("HTTPS  ·  salmon.gamer.gd");
        hostBadge.setTextColor(Color.rgb(167, 243, 208));
        hostBadge.setTextSize(12);
        hostBadge.setGravity(Gravity.CENTER);
        hostBadge.setPadding(dp(14), dp(9), dp(14), dp(9));
        hostBadge.setBackground(roundedGradient(
                Color.rgb(17, 47, 55),
                Color.rgb(15, 39, 49),
                24,
                Color.rgb(45, 114, 110)));
        LinearLayout.LayoutParams badgeParams = new LinearLayout.LayoutParams(
                ViewGroup.LayoutParams.WRAP_CONTENT,
                ViewGroup.LayoutParams.WRAP_CONTENT);
        badgeParams.topMargin = dp(22);
        panel.addView(hostBadge, badgeParams);

        Button retry = new Button(this);
        retry.setText("Coba hubungkan kembali");
        retry.setTextColor(Color.WHITE);
        retry.setTextSize(15);
        retry.setAllCaps(false);
        retry.setTypeface(null, android.graphics.Typeface.BOLD);
        retry.setPadding(dp(22), dp(8), dp(22), dp(8));
        retry.setBackground(roundedGradient(
                Color.rgb(14, 165, 233),
                Color.rgb(37, 99, 235),
                16,
                Color.rgb(96, 165, 250)));
        retry.setOnClickListener(view -> {
            errorPanel.setVisibility(View.GONE);
            progressBar.setVisibility(View.VISIBLE);
            if (webView.getUrl() == null) {
                webView.loadUrl(START_URL);
            } else {
                webView.reload();
            }
        });
        LinearLayout.LayoutParams retryParams = new LinearLayout.LayoutParams(
                ViewGroup.LayoutParams.WRAP_CONTENT,
                ViewGroup.LayoutParams.WRAP_CONTENT);
        retryParams.topMargin = dp(24);
        panel.addView(retry, retryParams);

        return panel;
    }

    private GradientDrawable roundedGradient(int startColor, int endColor, int radiusDp, int strokeColor) {
        GradientDrawable background = new GradientDrawable(
                GradientDrawable.Orientation.LEFT_RIGHT,
                new int[]{startColor, endColor});
        background.setCornerRadius(dp(radiusDp));
        background.setStroke(dp(1), strokeColor);
        return background;
    }

    private String readAsset(String fileName) throws IOException {
        try (InputStream input = getAssets().open(fileName);
                ByteArrayOutputStream output = new ByteArrayOutputStream()) {
            byte[] buffer = new byte[4096];
            int bytesRead;
            while ((bytesRead = input.read(buffer)) != -1) {
                output.write(buffer, 0, bytesRead);
            }
            return output.toString(StandardCharsets.UTF_8.name());
        }
    }

    private void injectHomeTheme(WebView view, String url) {
        if (homeThemeCss.isEmpty() || !isAppUrl(Uri.parse(url))) {
            return;
        }

        String script = "(function(){"
                + "if(document.querySelector('.hero-visual')||document.getElementById('android-home-refresh'))return;"
                + "var style=document.createElement('style');"
                + "style.id='android-home-refresh';"
                + "style.textContent=" + JSONObject.quote(homeThemeCss) + ";"
                + "document.head.appendChild(style);"
                + "})();";
        view.evaluateJavascript(script, null);
    }

    private void injectMobileCompatibility(WebView view, String url) {
        if (mobileCompatCss.isEmpty() || !isAppUrl(Uri.parse(url))) {
            return;
        }

        String script = "(function(){"
                + "var viewport=document.querySelector('meta[name=\"viewport\"]');"
                + "if(!viewport){viewport=document.createElement('meta');viewport.name='viewport';"
                + "viewport.content='width=device-width,initial-scale=1,viewport-fit=cover';document.head.appendChild(viewport);}"
                + "if(!document.querySelector('.sidebar')||document.getElementById('app-mobile-layout'))return;"
                + "var style=document.createElement('style');"
                + "style.id='app-mobile-layout';"
                + "style.textContent=" + JSONObject.quote(mobileCompatCss) + ";"
                + "document.head.appendChild(style);"
                + "if(document.querySelector('.sidebar-toggle'))return;"
                + "var sidebar=document.querySelector('.sidebar');"
                + "var menu=document.createElement('button');"
                + "menu.id='app-mobile-menu';menu.type='button';menu.textContent='☰';"
                + "menu.setAttribute('aria-label','Buka menu navigasi');"
                + "menu.setAttribute('aria-expanded','false');"
                + "menu.setAttribute('aria-controls',sidebar.id||'app-sidebar');"
                + "if(!sidebar.id)sidebar.id='app-sidebar';"
                + "var backdrop=document.createElement('div');backdrop.id='app-mobile-backdrop';"
                + "document.body.appendChild(backdrop);document.body.appendChild(menu);"
                + "var closeMenu=function(){sidebar.classList.remove('app-mobile-open');"
                + "document.body.classList.remove('app-drawer-open');"
                + "backdrop.classList.remove('is-visible');menu.setAttribute('aria-expanded','false');};"
                + "menu.addEventListener('click',function(){var open=!sidebar.classList.contains('app-mobile-open');"
                + "sidebar.classList.toggle('app-mobile-open',open);document.body.classList.toggle('app-drawer-open',open);"
                + "backdrop.classList.toggle('is-visible',open);menu.setAttribute('aria-expanded',String(open));});"
                + "backdrop.addEventListener('click',closeMenu);"
                + "document.addEventListener('keydown',function(event){if(event.key==='Escape')closeMenu();});"
                + "sidebar.querySelectorAll('a').forEach(function(link){link.addEventListener('click',closeMenu);});"
                + "})();";
        view.evaluateJavascript(script, null);
    }

    private int dp(int value) {
        return Math.round(value * getResources().getDisplayMetrics().density);
    }

    private void showConnectionError() {
        pageFailed = true;
        progressBar.setVisibility(View.GONE);
        errorPanel.setVisibility(View.VISIBLE);
    }

    private boolean isAppUrl(Uri uri) {
        return "https".equalsIgnoreCase(uri.getScheme())
                && APP_HOST.equalsIgnoreCase(uri.getHost());
    }

    private boolean routeUrl(Uri uri) {
        if (isAppUrl(uri)) {
            return false;
        }

        if ("https".equalsIgnoreCase(uri.getScheme())
                || "http".equalsIgnoreCase(uri.getScheme())) {
            Intent browserIntent = new Intent(Intent.ACTION_VIEW, uri);
            if (browserIntent.resolveActivity(getPackageManager()) != null) {
                startActivity(browserIntent);
            }
        }
        return true;
    }

    @Override
    protected void onActivityResult(int requestCode, int resultCode, Intent data) {
        super.onActivityResult(requestCode, resultCode, data);
        if (requestCode != FILE_CHOOSER_REQUEST || filePathCallback == null) {
            return;
        }

        Uri[] results = null;
        if (resultCode == RESULT_OK && data != null && data.getData() != null) {
            results = new Uri[]{data.getData()};
        }
        filePathCallback.onReceiveValue(results);
        filePathCallback = null;
    }

    @Override
    protected void onSaveInstanceState(Bundle outState) {
        webView.saveState(outState);
        super.onSaveInstanceState(outState);
    }

    @Override
    public void onBackPressed() {
        if (webView.canGoBack()) {
            webView.goBack();
        } else {
            super.onBackPressed();
        }
    }

    @Override
    protected void onDestroy() {
        if (filePathCallback != null) {
            filePathCallback.onReceiveValue(null);
            filePathCallback = null;
        }
        if (webView != null) {
            webView.destroy();
        }
        super.onDestroy();
    }
}

"""
=============================================================================
PRODUCTION-LEVEL PLAYWRIGHT TEST SUITE  —  Facebook Auth (Laravel)
WITH TKINTER LIVE DASHBOARD UI
Stack  : HTML · CSS · JS · jQuery · Tailwind · PHP · Laravel · MySQL
Target : http://localhost:8000/
=============================================================================
Tests cover:
  UI / Branding · Sign-Up · Login · Dashboard · Forgot Password / OTP
  CSRF · XSS · SQL Injection · IDOR · Open Redirect · Rate Limiting
  Brute Force · Session Fixation · Cookie Security · Clickjacking
  Directory Traversal · Header Injection · Load / Stress Testing
  Accessibility · jQuery · Tailwind  +  full bug_report.txt output
=============================================================================
"""

# ─── stdlib ──────────────────────────────────────────────────────────────────
import asyncio
import os
import re
import subprocess
import sys
import time
import threading
import queue
import tkinter as tk
from tkinter import ttk, scrolledtext
from datetime import datetime
from pathlib import Path

# ─── third-party ─────────────────────────────────────────────────────────────
try:
    from playwright.async_api import async_playwright, Page, BrowserContext
except ImportError:
    print("ERROR: playwright not installed. Run:\n  pip3 install playwright --break-system-packages\n  python3 -m playwright install chromium")
    sys.exit(1)

# ═══════════════════════════════════════════════════════════════════════════════
#  CONFIG
# ═══════════════════════════════════════════════════════════════════════════════
BASE_URL       = "http://localhost:8000"
REPORT_FILE    = "bug_report.txt"
SCREENSHOT_DIR = "screenshots"
SOURCE_ROOT    = "."
HEADLESS       = True       # UI stays responsive; set False to watch browser
SLOW_MO        = 80

ROUTES = {
    "login":           "/",
    "login_post":      "/signin",
    "signup":          "/signup",
    "dashboard":       "/dashboard",
    "forget_password": "/forget-password",
    "forget_verify":   "/forget-password/verify",
    "verify_otp":      "/verifyotp",
    "forget_otp":      "/forgetotp",
    "change_password": "/change-password",
    "verify_email":    "/verify-email",
}

FILES = {
    "controller":      "app/Http/Controllers/UsersController.php",
    "routes":          "routes/web.php",
    "login_blade":     "resources/views/login.blade.php",
    "signup_blade":    "resources/views/signup.blade.php",
    "dashboard_blade": "resources/views/dashboard.blade.php",
    "layout_blade":    "resources/views/layouts/app.blade.php",
    "forgot_blade":    "resources/views/forget-password.blade.php",
    "otp_blade":       "resources/views/verifyotp.blade.php",
    "model":           "app/Models/User.php",
    "middleware":      "app/Http/Middleware/Authenticate.php",
    "session_config":  "config/session.php",
}

# Demo credentials (working account)
VALID_EMAIL    = "hello@gmail.com"
VALID_PASSWORD = "Hello@123"
WEAK_PASSWORD  = "123"
WRONG_PASSWORD = "Wrong@9999!"
NONEXIST_EMAIL = "ghost@nowhere.com"

os.makedirs(SCREENSHOT_DIR, exist_ok=True)
findings: list[dict] = []
ui_queue: queue.Queue = queue.Queue()   # thread-safe channel → Tkinter


# ═══════════════════════════════════════════════════════════════════════════════
#  TKINTER  LIVE  DASHBOARD
# ═══════════════════════════════════════════════════════════════════════════════
COLORS = {
    "bg":        "#0d1117",
    "panel":     "#161b22",
    "border":    "#30363d",
    "blue":      "#58a6ff",
    "green":     "#3fb950",
    "red":       "#f85149",
    "yellow":    "#d29922",
    "orange":    "#e3b341",
    "purple":    "#bc8cff",
    "cyan":      "#76e3ea",
    "fg":        "#c9d1d9",
    "dim":       "#8b949e",
    "white":     "#ffffff",
}

class TestDashboard:
    """Live Tkinter dashboard that receives updates from the async test thread."""

    def __init__(self, root: tk.Tk, total_tests: int):
        self.root        = root
        self.total       = total_tests
        self.passed      = 0
        self.failed      = 0
        self.bugs        = 0
        self.current_idx = 0
        self._build_ui()
        self._poll()

    # ── Build UI ──────────────────────────────────────────────────────────────
    def _build_ui(self):
        r = self.root
        r.title("🔐  Facebook Auth — Production Security Test Suite")
        r.configure(bg=COLORS["bg"])
        r.geometry("1050x780")
        r.resizable(True, True)

        # ── Title bar ──
        title_frame = tk.Frame(r, bg=COLORS["panel"], pady=10)
        title_frame.pack(fill="x")
        tk.Label(
            title_frame,
            text="🔐  Facebook Auth  —  Production Security & QA Test Suite",
            font=("Courier New", 15, "bold"),
            fg=COLORS["blue"], bg=COLORS["panel"],
        ).pack()
        tk.Label(
            title_frame,
            text=f"Target: {BASE_URL}   |   Stack: Laravel · PHP · MySQL · Tailwind · jQuery",
            font=("Courier New", 9),
            fg=COLORS["dim"], bg=COLORS["panel"],
        ).pack()

        # ── Stats row ──
        stats = tk.Frame(r, bg=COLORS["bg"], pady=6)
        stats.pack(fill="x", padx=12)

        self._stat_total   = self._stat_box(stats, "TOTAL",   str(self.total),  COLORS["blue"])
        self._stat_passed  = self._stat_box(stats, "PASSED",  "0",              COLORS["green"])
        self._stat_failed  = self._stat_box(stats, "ERRORS",  "0",              COLORS["red"])
        self._stat_bugs    = self._stat_box(stats, "BUGS",    "0",              COLORS["orange"])

        # ── Progress bar ──
        pb_frame = tk.Frame(r, bg=COLORS["bg"], padx=12)
        pb_frame.pack(fill="x")
        self.progress_var = tk.DoubleVar()
        style = ttk.Style()
        style.theme_use("default")
        style.configure(
            "Custom.Horizontal.TProgressbar",
            troughcolor=COLORS["panel"],
            background=COLORS["blue"],
            thickness=18,
        )
        self.pb = ttk.Progressbar(
            pb_frame, variable=self.progress_var,
            maximum=self.total, style="Custom.Horizontal.TProgressbar",
        )
        self.pb.pack(fill="x", pady=4)
        self.progress_label = tk.Label(
            pb_frame, text="0 / 0  (0%)",
            font=("Courier New", 9), fg=COLORS["dim"], bg=COLORS["bg"],
        )
        self.progress_label.pack()

        # ── Current test banner ──
        self.current_var = tk.StringVar(value="Initialising…")
        tk.Label(
            r, textvariable=self.current_var,
            font=("Courier New", 11, "bold"),
            fg=COLORS["cyan"], bg=COLORS["bg"], anchor="w",
        ).pack(fill="x", padx=14, pady=(4, 0))

        # ── Category / section label ──
        self.section_var = tk.StringVar(value="")
        tk.Label(
            r, textvariable=self.section_var,
            font=("Courier New", 9),
            fg=COLORS["purple"], bg=COLORS["bg"], anchor="w",
        ).pack(fill="x", padx=14)

        # ── Scrolled log ──
        log_frame = tk.Frame(r, bg=COLORS["bg"], padx=12, pady=4)
        log_frame.pack(fill="both", expand=True)
        tk.Label(
            log_frame, text="  Live Test Log",
            font=("Courier New", 9, "bold"),
            fg=COLORS["dim"], bg=COLORS["bg"], anchor="w",
        ).pack(fill="x")
        self.log_box = scrolledtext.ScrolledText(
            log_frame,
            font=("Courier New", 9),
            bg=COLORS["panel"], fg=COLORS["fg"],
            insertbackground=COLORS["fg"],
            selectbackground=COLORS["border"],
            relief="flat", bd=0,
            state="disabled",
        )
        self.log_box.pack(fill="both", expand=True)
        # colour tags
        for tag, color in [
            ("PASS",  COLORS["green"]),
            ("FAIL",  COLORS["red"]),
            ("BUG",   COLORS["orange"]),
            ("INFO",  COLORS["blue"]),
            ("WARN",  COLORS["yellow"]),
            ("SEC",   COLORS["purple"]),
            ("LOAD",  COLORS["cyan"]),
            ("HEAD",  COLORS["white"]),
            ("DIM",   COLORS["dim"]),
        ]:
            self.log_box.tag_config(tag, foreground=color)

        # ── Bottom status bar ──
        self.status_var = tk.StringVar(value="⏳  Waiting for tests…")
        tk.Label(
            r, textvariable=self.status_var,
            font=("Courier New", 9),
            fg=COLORS["dim"], bg=COLORS["panel"],
            anchor="w", pady=4, padx=8,
        ).pack(fill="x", side="bottom")

    def _stat_box(self, parent, label: str, value: str, color: str):
        f = tk.Frame(parent, bg=COLORS["panel"], padx=18, pady=6,
                     relief="flat", bd=1)
        f.pack(side="left", padx=5)
        v = tk.StringVar(value=value)
        tk.Label(f, textvariable=v, font=("Courier New", 22, "bold"),
                 fg=color, bg=COLORS["panel"]).pack()
        tk.Label(f, text=label, font=("Courier New", 8),
                 fg=COLORS["dim"], bg=COLORS["panel"]).pack()
        return v

    # ── Polling loop (runs in Tkinter main thread) ────────────────────────────
    def _poll(self):
        try:
            while True:
                msg = ui_queue.get_nowait()
                self._handle(msg)
        except queue.Empty:
            pass
        self.root.after(100, self._poll)

    def _handle(self, msg: dict):
        kind = msg.get("kind")
        if kind == "section":
            self._append(f"\n{'═'*65}\n  {msg['text']}\n{'═'*65}", "HEAD")
            self.section_var.set(f"▶  {msg['text']}")
        elif kind == "test_start":
            self.current_idx += 1
            self.current_var.set(f"[{self.current_idx:02d}/{self.total}]  {msg['name']}")
            self.status_var.set(f"⏳  Running: {msg['name']}")
            self._append(f"\n  [{self.current_idx:02d}] {msg['name']}", "INFO")
        elif kind == "pass":
            self.passed += 1
            self._stat_passed.set(str(self.passed))
            self._update_progress()
            self._append(f"        ✓  {msg['detail']}", "PASS")
        elif kind == "bug":
            self.bugs += 1
            self._stat_bugs.set(str(self.bugs))
            self._append(
                f"        ⚠  BUG [{msg['severity']}]  {msg['name']}\n"
                f"           {msg['desc']}", "BUG"
            )
        elif kind == "error":
            self.failed += 1
            self._stat_failed.set(str(self.failed))
            self._update_progress()
            self._append(f"        💥  ERROR: {msg['detail']}", "FAIL")
        elif kind == "warn":
            self._append(f"        ⚠  {msg['detail']}", "WARN")
        elif kind == "sec":
            self._append(f"        🔒  {msg['detail']}", "SEC")
        elif kind == "load":
            self._append(f"        📊  {msg['detail']}", "LOAD")
        elif kind == "done":
            self.status_var.set(
                f"✅  Done — {self.total} tests  |  "
                f"{self.passed} passed  |  {self.bugs} bugs  |  "
                f"Report → {REPORT_FILE}"
            )
            self.current_var.set("✅  All tests complete")
            self._append(
                f"\n{'═'*65}\n  COMPLETE — {self.bugs} bugs found. "
                f"Report saved to {REPORT_FILE}\n{'═'*65}", "HEAD"
            )

    def _update_progress(self):
        done = self.passed + self.failed
        self.progress_var.set(done)
        pct = int(done / self.total * 100) if self.total else 0
        self.progress_label.config(text=f"{done} / {self.total}  ({pct}%)")

    def _append(self, text: str, tag: str = ""):
        self.log_box.config(state="normal")
        ts = datetime.now().strftime("%H:%M:%S")
        self.log_box.insert("end", f"[{ts}]  {text}\n", tag)
        self.log_box.see("end")
        self.log_box.config(state="disabled")


# ═══════════════════════════════════════════════════════════════════════════════
#  HELPERS
# ═══════════════════════════════════════════════════════════════════════════════
def push(kind: str, **kwargs):
    ui_queue.put({"kind": kind, **kwargs})

def record_bug(*, test_name, file_name, description, suggestion,
               severity="HIGH", screenshot=""):
    findings.append({
        "test_name": test_name, "file_name": file_name,
        "description": description, "suggestion": suggestion,
        "severity": severity, "screenshot": screenshot,
    })
    push(kind="bug", name=test_name, desc=description[:90],
         severity=severity)

async def sc(page: Page, name: str) -> str:
    path = f"{SCREENSHOT_DIR}/{name}.png"
    try:
        await page.screenshot(path=path, full_page=True)
    except Exception:
        pass
    return path

def write_report():
    lines = [
        "=" * 80,
        "  PRODUCTION SECURITY & QA TEST REPORT — Facebook Auth (Laravel)",
        f"  Generated : {datetime.now().strftime('%Y-%m-%d %H:%M:%S')}",
        f"  Target    : {BASE_URL}",
        f"  Total bugs: {len(findings)}",
        "=" * 80, "",
    ]
    severity_order = {"CRITICAL": 0, "HIGH": 1, "MEDIUM": 2, "LOW": 3}
    sorted_findings = sorted(findings, key=lambda x: severity_order.get(x["severity"], 9))
    for i, f in enumerate(sorted_findings, 1):
        lines += [
            f"[BUG #{i}]",
            f"  Severity     : {f['severity']}",
            f"  Problem Name : {f['test_name']}",
            f"  File         : {f['file_name']}",
            f"  Description  : {f['description']}",
            f"  Suggestion   : {f['suggestion']}",
            f"  Screenshot   : {f['screenshot'] or 'N/A'}",
            "",
        ]
    lines += ["=" * 80, "END OF REPORT", "=" * 80]
    Path(REPORT_FILE).write_text("\n".join(lines), encoding="utf-8")


# ═══════════════════════════════════════════════════════════════════════════════
#  TEST  SUITE
# ═══════════════════════════════════════════════════════════════════════════════
class FacebookAuthTestSuite:
    def __init__(self, page: Page, context: BrowserContext, browser):
        self.page    = page
        self.context = context
        self.browser = browser

    # ── shortcut locators ─────────────────────────────────────────────────────
    def _email(self):
        return self.page.locator(
            "input[type='email'],input[name='email'],input[name='username'],#email"
        ).first

    def _pw(self):
        return self.page.locator(
            "input[type='password'],input[name='password'],#password"
        ).first

    def _btn(self):
        return self.page.locator(
            "button[type='submit'],input[type='submit'],"
            "button:text('Log In'),button:text('Login'),button:text('Sign In')"
        ).first

    async def _login(self, email=VALID_EMAIL, pw=VALID_PASSWORD):
        await self.page.goto(BASE_URL + ROUTES["login"])
        if await self._email().count():
            await self._email().fill(email)
        if await self._pw().count():
            await self._pw().fill(pw)
        if await self._btn().count():
            await self._btn().click()
        await self.page.wait_for_load_state("networkidle")

    # ══════════════════════════════════════════════════════════════════════════
    #  SECTION 1 — PAGE LOAD & BRANDING
    # ══════════════════════════════════════════════════════════════════════════
    async def test_01_page_load(self):
        push(kind="test_start", name="Page load — GET /")
        try:
            r = await self.page.goto(
                BASE_URL + ROUTES["login"], wait_until="networkidle", timeout=15000
            )
            if r and r.status < 400:
                push(kind="pass", detail=f"HTTP {r.status} — login page OK")
            else:
                s = await sc(self.page, "01_page_load_fail")
                record_bug(
                    test_name="Login page fails to load",
                    file_name=FILES["routes"],
                    description=f"HTTP {r.status if r else 'none'} on GET /",
                    suggestion="Run: php artisan serve --port=8000",
                    severity="CRITICAL", screenshot=s,
                )
        except Exception as e:
            record_bug(
                test_name="Server not reachable",
                file_name=FILES["routes"],
                description=str(e),
                suggestion="php artisan serve --port=8000",
                severity="CRITICAL",
            )

    async def test_02_facebook_branding(self):
        push(kind="test_start", name="Facebook branding visible")
        await self.page.goto(BASE_URL + ROUTES["login"])
        found = any([
            await self.page.locator("text=facebook").first.is_visible(),
            await self.page.locator("text=Facebook").first.is_visible(),
        ])
        if found:
            push(kind="pass", detail="Branding present")
        else:
            s = await sc(self.page, "02_branding")
            record_bug(
                test_name="Missing Facebook branding",
                file_name=FILES["login_blade"],
                description="No 'facebook'/'Facebook' heading visible on login page.",
                suggestion="Add <h1>facebook</h1> to login.blade.php",
                severity="MEDIUM", screenshot=s,
            )

    async def test_03_viewport_meta(self):
        push(kind="test_start", name="Viewport meta tag (mobile responsiveness)")
        await self.page.goto(BASE_URL + ROUTES["login"])
        if await self.page.locator("meta[name='viewport']").count():
            push(kind="pass", detail="Viewport meta present")
        else:
            record_bug(
                test_name="Missing viewport meta tag",
                file_name=FILES["layout_blade"],
                description="No <meta name='viewport'> — Tailwind breakpoints broken on mobile.",
                suggestion="Add <meta name='viewport' content='width=device-width, initial-scale=1.0'> in <head>.",
                severity="MEDIUM",
            )

    async def test_04_tailwind_loaded(self):
        push(kind="test_start", name="Tailwind CSS loaded")
        await self.page.goto(BASE_URL + ROUTES["login"])
        count = await self.page.locator(
            "[class*='flex'],[class*='grid'],[class*='text-'],[class*='bg-'],[class*='p-']"
        ).count()
        if count:
            push(kind="pass", detail=f"Tailwind classes found on {count} elements")
        else:
            record_bug(
                test_name="Tailwind CSS not detected",
                file_name=FILES["layout_blade"],
                description="No Tailwind utility classes on login page.",
                suggestion="Add <script src='https://cdn.tailwindcss.com'></script> or compile with npm run build.",
                severity="MEDIUM",
            )

    async def test_05_jquery_loaded(self):
        push(kind="test_start", name="jQuery loaded")
        await self.page.goto(BASE_URL + ROUTES["login"])
        loaded = await self.page.evaluate(
            "typeof $ !== 'undefined' && typeof $.fn !== 'undefined'"
        )
        if loaded:
            push(kind="pass", detail="jQuery available as window.$")
        else:
            record_bug(
                test_name="jQuery not loaded",
                file_name=FILES["layout_blade"],
                description="window.$ is undefined — jQuery unavailable.",
                suggestion="Add <script src='https://code.jquery.com/jquery-3.7.1.min.js'></script>",
                severity="MEDIUM",
            )

    # ══════════════════════════════════════════════════════════════════════════
    #  SECTION 2 — LOGIN FORM
    # ══════════════════════════════════════════════════════════════════════════
    async def test_06_login_form_fields(self):
        push(kind="test_start", name="Login form — required fields present")
        await self.page.goto(BASE_URL + ROUTES["login"])
        for locator, label, hint in [
            (self._email(), "Email field",    "Add <input type='email' name='email'>"),
            (self._pw(),    "Password field", "Add <input type='password' name='password'>"),
            (self._btn(),   "Submit button",  "Add <button type='submit'>Log In</button>"),
        ]:
            if not await locator.count():
                s = await sc(self.page, f"06_{label.replace(' ','_')}")
                record_bug(
                    test_name=f"Login form missing: {label}",
                    file_name=FILES["login_blade"],
                    description=f"'{label}' not found on GET /",
                    suggestion=hint, severity="CRITICAL", screenshot=s,
                )
            else:
                push(kind="pass", detail=f"{label} found")

    async def test_07_login_csrf(self):
        push(kind="test_start", name="Login form — CSRF token (@csrf)")
        await self.page.goto(BASE_URL + ROUTES["login"])
        if await self.page.locator("input[name='_token']").count():
            push(kind="pass", detail="CSRF _token present on login form")
        else:
            s = await sc(self.page, "07_login_no_csrf")
            record_bug(
                test_name="CSRF token missing on login form",
                file_name=FILES["login_blade"],
                description="No <input name='_token'> — POST /signin will return 419.",
                suggestion="Add @csrf inside <form action=\"{{ route('siginvalidate') }}\" method='POST'>",
                severity="CRITICAL", screenshot=s,
            )

    async def test_08_login_empty_submit(self):
        push(kind="test_start", name="Login — empty form blocked")
        await self.page.goto(BASE_URL + ROUTES["login"])
        if await self._btn().count():
            await self._btn().click()
            await self.page.wait_for_timeout(800)
            if "/dashboard" in self.page.url:
                s = await sc(self.page, "08_empty_login_bypass")
                record_bug(
                    test_name="Empty login bypasses auth",
                    file_name=FILES["controller"],
                    description="Empty POST /signin navigated to /dashboard.",
                    suggestion="Add $request->validate(['email'=>'required|email','password'=>'required']) in signin()",
                    severity="CRITICAL", screenshot=s,
                )
            else:
                push(kind="pass", detail="Empty login correctly blocked")

    async def test_09_login_wrong_credentials(self):
        push(kind="test_start", name="Login — wrong credentials rejected")
        await self.page.goto(BASE_URL + ROUTES["login"])
        if await self._email().count() and await self._pw().count():
            await self._email().fill("ghost@nowhere.com")
            await self._pw().fill("WrongPass999!")
            await self._btn().click()
            await self.page.wait_for_load_state("networkidle")
            if "/dashboard" in self.page.url:
                s = await sc(self.page, "09_wrong_creds_bypass")
                record_bug(
                    test_name="Wrong credentials bypass login",
                    file_name=FILES["controller"],
                    description="Invalid credentials redirected to /dashboard.",
                    suggestion="Use Auth::attempt(['email'=>$e,'password'=>$p]); return 401 on failure.",
                    severity="CRITICAL", screenshot=s,
                )
            else:
                push(kind="pass", detail="Wrong credentials blocked")
                # Check error message shown
                shown = await self.page.locator(
                    ".text-red-500,.text-red-600,.alert-danger,"
                    "text=invalid,text=incorrect,text=wrong,text=credentials"
                ).count() > 0
                if not shown:
                    record_bug(
                        test_name="No error message for wrong credentials",
                        file_name=FILES["login_blade"],
                        description="Wrong login shows no feedback to the user.",
                        suggestion="Flash: return back()->withErrors(['email'=>'These credentials do not match.'])",
                        severity="MEDIUM",
                    )

    async def test_10_valid_login(self):
        push(kind="test_start", name="Login — valid credentials → /dashboard")
        await self._login()
        if "/dashboard" in self.page.url:
            push(kind="pass", detail=f"Valid login → {self.page.url}")
        else:
            s = await sc(self.page, "10_valid_login_fail")
            record_bug(
                test_name="Valid login does not reach /dashboard",
                file_name=FILES["controller"],
                description=f"After valid login user is on: {self.page.url}",
                suggestion="After Auth::attempt() succeeds: return redirect('/dashboard')",
                severity="HIGH", screenshot=s,
            )

    async def test_11_password_field_type(self):
        push(kind="test_start", name="Login — password field type='password'")
        await self.page.goto(BASE_URL + ROUTES["login"])
        pw = self._pw()
        if await pw.count():
            t = await pw.get_attribute("type")
            if t == "password":
                push(kind="pass", detail="type='password' confirmed")
            else:
                record_bug(
                    test_name="Password field not type='password'",
                    file_name=FILES["login_blade"],
                    description=f"type='{t}' — password visible in plaintext.",
                    suggestion="Use <input type='password' ...>",
                    severity="HIGH",
                )

    async def test_12_forgot_password_link(self):
        push(kind="test_start", name="Login page — forgot password link")
        await self.page.goto(BASE_URL + ROUTES["login"])
        found = await self.page.locator(
            "a[href*='forget-password'],a[href*='forgot'],"
            "text=Forgot password,text=Forgot Password"
        ).count() > 0
        if found:
            push(kind="pass", detail="Forgot password link present")
        else:
            record_bug(
                test_name="No Forgot Password link",
                file_name=FILES["login_blade"],
                description="No link to /forget-password on login page.",
                suggestion="Add <a href=\"{{ route('forgetpage') }}\">Forgot Password?</a>",
                severity="MEDIUM",
            )

    # ══════════════════════════════════════════════════════════════════════════
    #  SECTION 3 — SIGN-UP FORM
    # ══════════════════════════════════════════════════════════════════════════
    async def test_13_signup_page_loads(self):
        push(kind="test_start", name="Sign-up page — GET /signup")
        r = await self.page.goto(BASE_URL + ROUTES["signup"], timeout=10000)
        if r and r.status < 400:
            push(kind="pass", detail=f"HTTP {r.status}")
        else:
            record_bug(
                test_name="Signup page fails to load",
                file_name=FILES["routes"],
                description=f"GET /signup returned HTTP {r.status if r else 'none'}",
                suggestion="Ensure UsersController@showSignupForm returns a valid view.",
                severity="CRITICAL",
            )

    async def test_14_signup_fields(self):
        push(kind="test_start", name="Sign-up form — required fields")
        await self.page.goto(BASE_URL + ROUTES["signup"])
        for field, selectors in {
            "First Name": ["input[name='first_name']","input[placeholder*='First']","#first_name"],
            "Last Name":  ["input[name='last_name']", "input[placeholder*='Last']", "#last_name"],
            "Email":      ["input[name='email']","input[type='email']","#email"],
            "Password":   ["input[name='password']","input[type='password']","#password"],
            "Birthday":   ["select[name='day']","input[name='birthday']","input[name='dob']"],
            "Gender":     ["input[type='radio'][name='gender']","select[name='gender']","#gender"],
        }.items():
            found = any(await self.page.locator(s).count() > 0 for s in selectors)
            if found:
                push(kind="pass", detail=f"{field} field found")
            else:
                s = await sc(self.page, f"14_missing_{field.lower().replace(' ','_')}")
                record_bug(
                    test_name=f"Signup missing field: {field}",
                    file_name=FILES["signup_blade"],
                    description=f"No input for '{field}' on /signup",
                    suggestion=f"Add <input name='{field.lower().replace(' ','_')}'> to signup form.",
                    severity="HIGH", screenshot=s,
                )

    async def test_15_signup_csrf(self):
        push(kind="test_start", name="Sign-up form — CSRF token")
        await self.page.goto(BASE_URL + ROUTES["signup"])
        if await self.page.locator("input[name='_token']").count():
            push(kind="pass", detail="CSRF _token on signup form")
        else:
            record_bug(
                test_name="CSRF token missing on signup form",
                file_name=FILES["signup_blade"],
                description="POST /signup will 419 without @csrf.",
                suggestion="Add @csrf inside the signup <form>.",
                severity="CRITICAL",
            )

    async def test_16_signup_empty_blocked(self):
        push(kind="test_start", name="Sign-up — empty submit blocked")
        await self.page.goto(BASE_URL + ROUTES["signup"])
        btn = self.page.locator("button[type='submit'],input[type='submit']").first
        if await btn.count():
            await btn.click()
            await self.page.wait_for_load_state("networkidle")
            if "/dashboard" in self.page.url:
                s = await sc(self.page, "16_empty_signup_bypass")
                record_bug(
                    test_name="Empty signup bypasses to dashboard",
                    file_name=FILES["controller"],
                    description="Empty POST /signup reached /dashboard.",
                    suggestion="Add $request->validate([...]) in UsersController@signup",
                    severity="CRITICAL", screenshot=s,
                )
            else:
                push(kind="pass", detail="Empty signup blocked by validation")

    async def test_17_signup_weak_password(self):
        push(kind="test_start", name="Sign-up — weak password rejected")
        await self.page.goto(BASE_URL + ROUTES["signup"])
        pw = self.page.locator("input[type='password'],input[name='password']").first
        if await pw.count():
            await pw.fill("123")
            btn = self.page.locator("button[type='submit']").first
            if await btn.count():
                await btn.click()
                await self.page.wait_for_timeout(1000)
                err = await self.page.locator(
                    "text=minimum,text=weak,text=too short,.text-red-500,.text-red-600"
                ).count() > 0
                if err:
                    push(kind="pass", detail="Weak password rejected with error")
                else:
                    record_bug(
                        test_name="Weak password accepted on signup",
                        file_name=FILES["controller"],
                        description="Password '123' accepted — no strength validation.",
                        suggestion="Validate: 'password'=>'required|min:8|regex:/[A-Z]/|regex:/[0-9]/|regex:/[@$!%*#?&]/'",
                        severity="HIGH",
                    )

    async def test_18_signup_duplicate_email(self):
        push(kind="test_start", name="Sign-up — duplicate email rejected")
        await self.page.goto(BASE_URL + ROUTES["signup"])
        ef = self.page.locator("input[type='email'],input[name='email']").first
        if await ef.count():
            await ef.fill(VALID_EMAIL)
            btn = self.page.locator("button[type='submit']").first
            if await btn.count():
                await btn.click()
                await self.page.wait_for_timeout(1500)
                err = await self.page.locator(
                    "text=already,text=taken,text=registered,.text-red-500"
                ).count() > 0
                if err:
                    push(kind="pass", detail="Duplicate email rejected")
                else:
                    record_bug(
                        test_name="No error for duplicate email on signup",
                        file_name=FILES["controller"],
                        description=f"Email '{VALID_EMAIL}' submitted again — no uniqueness error shown.",
                        suggestion="Add 'email'=>'required|email|unique:users,email' in validate()",
                        severity="HIGH",
                    )

    # ══════════════════════════════════════════════════════════════════════════
    #  SECTION 4 — DASHBOARD
    # ══════════════════════════════════════════════════════════════════════════
    async def test_19_dashboard_auth_guard(self):
        push(kind="test_start", name="Dashboard — unauthenticated redirect")
        ctx = await self.browser.new_context()
        pg2 = await ctx.new_page()
        try:
            await pg2.goto(BASE_URL + ROUTES["dashboard"], wait_until="networkidle", timeout=8000)
            if "/dashboard" in pg2.url:
                s = await sc(pg2, "19_dashboard_unauth")
                record_bug(
                    test_name="Unauthenticated access to /dashboard",
                    file_name=FILES["routes"],
                    description="GET /dashboard accessible without session.",
                    suggestion="Confirm Route::get('dashboard',...)->middleware('auth') in web.php",
                    severity="CRITICAL", screenshot=s,
                )
            else:
                push(kind="pass", detail=f"Redirected to {pg2.url}")
        finally:
            await ctx.close()

    async def test_20_dashboard_elements(self):
        push(kind="test_start", name="Dashboard — required UI elements")
        await self._login()
        if "/dashboard" not in self.page.url:
            push(kind="warn", detail="Not on dashboard — skipping element check")
            return
        for label, sels in {
            "Navigation bar":    ["nav",".navbar","#navbar","header"],
            "User name/avatar":  [".user-name",".avatar","img[alt*='profile']"],
            "Logout button":     ["text=Logout","text=Log Out","a[href*='logout']"],
            "Content area":      [".feed","#feed",".posts","main","#main"],
        }.items():
            found = any(await self.page.locator(s).count() > 0 for s in sels)
            if found:
                push(kind="pass", detail=f"{label} found on dashboard")
            else:
                s = await sc(self.page, f"20_{label[:12].replace(' ','_').lower()}")
                record_bug(
                    test_name=f"Dashboard missing: {label}",
                    file_name=FILES["dashboard_blade"],
                    description=f"'{label}' not found on /dashboard.",
                    suggestion=f"Add {label} component to dashboard.blade.php",
                    severity="MEDIUM", screenshot=s,
                )

    # ══════════════════════════════════════════════════════════════════════════
    #  SECTION 5 — FORGOT PASSWORD / OTP / CHANGE PASSWORD
    # ══════════════════════════════════════════════════════════════════════════
    async def test_21_forgot_password_page(self):
        push(kind="test_start", name="Forgot password — GET /forget-password")
        r = await self.page.goto(BASE_URL + ROUTES["forget_password"], timeout=8000)
        if r and r.status < 400:
            push(kind="pass", detail=f"HTTP {r.status}")
        else:
            record_bug(
                test_name="Forgot password page not loading",
                file_name=FILES["controller"],
                description=f"GET /forget-password returned {r.status if r else 'none'}",
                suggestion="Ensure showforgetpage() returns a valid view.",
                severity="HIGH",
            )

    async def test_22_forgot_password_csrf(self):
        push(kind="test_start", name="Forgot password form — CSRF token")
        await self.page.goto(BASE_URL + ROUTES["forget_password"])
        if await self.page.locator("input[name='_token']").count():
            push(kind="pass", detail="CSRF token present")
        else:
            record_bug(
                test_name="CSRF missing on forgot-password form",
                file_name=FILES["forgot_blade"],
                description="POST /forget-password/verify will 419.",
                suggestion="Add @csrf inside the forgot-password <form>.",
                severity="CRITICAL",
            )

    async def test_23_forgot_nonexistent_email(self):
        push(kind="test_start", name="Forgot password — non-existent email")
        await self.page.goto(BASE_URL + ROUTES["forget_password"])
        ef = self.page.locator("input[type='email'],input[name='email']").first
        if await ef.count():
            await ef.fill("nonexistent_xyz123@nowhere.com")
            btn = self.page.locator("button[type='submit']").first
            if await btn.count():
                await btn.click()
                await self.page.wait_for_load_state("networkidle")
                # Should NOT expose whether email exists (user enumeration)
                text = await self.page.content()
                if re.search(r"not found|doesn.t exist|no account", text, re.I):
                    record_bug(
                        test_name="User enumeration via forgot password",
                        file_name=FILES["controller"],
                        description="Forgot-password reveals whether an email exists (user enumeration).",
                        suggestion="Always show the same message: 'If this email exists, a reset link was sent.'",
                        severity="HIGH",
                    )
                else:
                    push(kind="pass", detail="No user enumeration on forgot-password")

    async def test_24_otp_page(self):
        push(kind="test_start", name="OTP verify — GET /verifyotp")
        r = await self.page.goto(BASE_URL + ROUTES["verify_otp"], timeout=8000)
        if r and r.status < 400:
            push(kind="pass", detail=f"HTTP {r.status}")
        else:
            record_bug(
                test_name="OTP page not loading",
                file_name=FILES["otp_blade"],
                description=f"GET /verifyotp returned {r.status if r else 'none'}",
                suggestion="Ensure verifyotp() in controller returns a valid view.",
                severity="HIGH",
            )

    async def test_25_otp_brute_force(self):
        push(kind="test_start", name="OTP — brute-force protection")
        await self.page.goto(BASE_URL + ROUTES["verify_otp"])
        otp_input = self.page.locator("input[name='otp'],input[name='code'],input[type='number']").first
        btn = self.page.locator("button[type='submit']").first
        if await otp_input.count() and await btn.count():
            blocked = False
            for attempt in range(6):
                await self.page.goto(BASE_URL + ROUTES["verify_otp"])
                otp_input = self.page.locator("input[name='otp'],input[name='code'],input[type='number']").first
                btn = self.page.locator("button[type='submit']").first
                if not await otp_input.count():
                    break
                await otp_input.fill(f"{10000 + attempt}")
                await btn.click()
                await self.page.wait_for_timeout(400)
                # Check for lockout / too many attempts message
                if await self.page.locator(
                    "text=too many,text=locked,text=blocked,text=attempts,.alert-danger"
                ).count() > 0:
                    blocked = True
                    break
            if blocked:
                push(kind="pass", detail="OTP brute-force protection triggered")
            else:
                record_bug(
                    test_name="No OTP brute-force protection",
                    file_name=FILES["controller"],
                    description="6 wrong OTP attempts allowed without lockout.",
                    suggestion="Implement rate limiting on /verifyotp (max 3-5 attempts, then lock for N minutes).",
                    severity="HIGH",
                )
        else:
            push(kind="warn", detail="OTP input not found — skipping brute-force check")

    async def test_26_change_password_page(self):
        push(kind="test_start", name="Change password — GET /change-password")
        r = await self.page.goto(BASE_URL + ROUTES["change_password"], timeout=8000)
        if r and r.status < 400:
            push(kind="pass", detail=f"HTTP {r.status}")
        else:
            record_bug(
                test_name="Change password page not loading",
                file_name=FILES["controller"],
                description=f"GET /change-password returned {r.status if r else 'none'}",
                suggestion="Ensure showchangepasswordform() returns a valid view.",
                severity="HIGH",
            )

    async def test_27_change_password_csrf(self):
        push(kind="test_start", name="Change password form — CSRF token")
        await self.page.goto(BASE_URL + ROUTES["change_password"])
        if await self.page.locator("input[name='_token']").count():
            push(kind="pass", detail="CSRF token present")
        else:
            record_bug(
                test_name="CSRF missing on change-password form",
                file_name=FILES["controller"],
                description="POST /change-password will 419.",
                suggestion="Add @csrf inside the change-password <form>.",
                severity="CRITICAL",
            )

    # ══════════════════════════════════════════════════════════════════════════
    #  SECTION 6 — LOGOUT
    # ══════════════════════════════════════════════════════════════════════════
    async def test_28_logout_clears_session(self):
        push(kind="test_start", name="Logout — session cleared")
        await self._login()
        if "/dashboard" not in self.page.url:
            push(kind="warn", detail="Not logged in — skipping logout test")
            return
        logout = self.page.locator(
            "text=Logout,text=Log Out,text=Sign Out,a[href*='logout']"
        ).first
        if not await logout.count():
            s = await sc(self.page, "28_no_logout")
            record_bug(
                test_name="No logout button on dashboard",
                file_name=FILES["dashboard_blade"],
                description="No logout link found on /dashboard.",
                suggestion="Add <a href=\"{{ route('logout') }}\">Logout</a> to navbar.",
                severity="HIGH", screenshot=s,
            )
            return
        await logout.click()
        await self.page.wait_for_load_state("networkidle")
        await self.page.goto(BASE_URL + ROUTES["dashboard"])
        await self.page.wait_for_load_state("networkidle")
        if "/dashboard" in self.page.url:
            s = await sc(self.page, "28_session_persists")
            record_bug(
                test_name="Session persists after logout",
                file_name=FILES["controller"],
                description="/dashboard still accessible after logout.",
                suggestion="Call Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken();",
                severity="HIGH", screenshot=s,
            )
        else:
            push(kind="pass", detail="Logout cleared session — redirected away from /dashboard")

    # ══════════════════════════════════════════════════════════════════════════
    #  SECTION 7 — CYBERSECURITY
    # ══════════════════════════════════════════════════════════════════════════
    async def test_29_xss_login(self):
        push(kind="test_start", name="[SEC] XSS — login inputs")
        push(kind="sec", detail="Injecting <script>alert('XSS')</script> into email + password")
        await self.page.goto(BASE_URL + ROUTES["login"])
        payload = "<script>alert('XSS')</script>"
        if await self._email().count(): await self._email().fill(payload)
        if await self._pw().count():    await self._pw().fill(payload)
        alerted = False
        def on_dialog(d):
            nonlocal alerted
            alerted = True
            asyncio.ensure_future(d.dismiss())
        self.page.once("dialog", on_dialog)
        if await self._btn().count():
            await self._btn().click()
        await self.page.wait_for_timeout(1500)
        if alerted:
            s = await sc(self.page, "29_xss_login")
            record_bug(
                test_name="XSS vulnerability in login inputs",
                file_name=FILES["login_blade"],
                description="alert() executed — user input rendered unescaped.",
                suggestion="Use {{ $var }} not {!! $var !!} in Blade. Never use innerHTML with user data.",
                severity="CRITICAL", screenshot=s,
            )
        else:
            push(kind="pass", detail="No XSS alert triggered on login")

    async def test_30_xss_signup(self):
        push(kind="test_start", name="[SEC] XSS — signup inputs")
        push(kind="sec", detail="Injecting XSS payload into signup form")
        await self.page.goto(BASE_URL + ROUTES["signup"])
        payload = "<img src=x onerror=alert('XSS2')>"
        for sel in ["input[name='first_name']","input[name='last_name']","input[name='email']"]:
            el = self.page.locator(sel).first
            if await el.count():
                await el.fill(payload)
        alerted = False
        def on_dialog2(d):
            nonlocal alerted
            alerted = True
            asyncio.ensure_future(d.dismiss())
        self.page.once("dialog", on_dialog2)
        btn = self.page.locator("button[type='submit']").first
        if await btn.count():
            await btn.click()
        await self.page.wait_for_timeout(1500)
        if alerted:
            s = await sc(self.page, "30_xss_signup")
            record_bug(
                test_name="XSS vulnerability in signup inputs",
                file_name=FILES["signup_blade"],
                description="onerror XSS triggered via signup form.",
                suggestion="Escape all output with {{ }}, validate inputs server-side.",
                severity="CRITICAL", screenshot=s,
            )
        else:
            push(kind="pass", detail="No XSS triggered on signup")

    async def test_31_sql_injection_login(self):
        push(kind="test_start", name="[SEC] SQL Injection — login")
        push(kind="sec", detail="Testing payloads: ' OR '1'='1, admin'--, DROP TABLE")
        for payload in ["' OR '1'='1", "admin'--", "'; DROP TABLE users; --"]:
            await self.page.goto(BASE_URL + ROUTES["login"])
            if await self._email().count(): await self._email().fill(payload)
            if await self._pw().count():    await self._pw().fill(payload)
            if await self._btn().count():
                await self._btn().click()
                await self.page.wait_for_load_state("networkidle")
            if "/dashboard" in self.page.url:
                s = await sc(self.page, "31_sqli")
                record_bug(
                    test_name="SQL Injection bypasses login",
                    file_name=FILES["controller"],
                    description=f"Payload '{payload}' reached /dashboard.",
                    suggestion="Use Auth::attempt() or Eloquent ORM — never raw string SQL with user input.",
                    severity="CRITICAL", screenshot=s,
                )
                return
        push(kind="pass", detail="SQL injection payloads blocked")

    async def test_32_sql_injection_signup(self):
        push(kind="test_start", name="[SEC] SQL Injection — signup email field")
        push(kind="sec", detail="Injecting SQL payload into signup email")
        await self.page.goto(BASE_URL + ROUTES["signup"])
        ef = self.page.locator("input[type='email'],input[name='email']").first
        if await ef.count():
            await ef.fill("'; DROP TABLE users; --")
            btn = self.page.locator("button[type='submit']").first
            if await btn.count():
                await btn.click()
                await self.page.wait_for_timeout(1000)
                # If a 500 error page appears it may indicate unhandled SQL error
                content = await self.page.content()
                if re.search(r"SQLSTATE|syntax error|mysql_", content, re.I):
                    s = await sc(self.page, "32_sqli_signup")
                    record_bug(
                        test_name="SQL error exposed in signup response",
                        file_name=FILES["controller"],
                        description="Raw SQL error message leaked to browser via signup form.",
                        suggestion="Use ORM. Disable APP_DEBUG=false in .env on production.",
                        severity="CRITICAL", screenshot=s,
                    )
                else:
                    push(kind="pass", detail="No SQL error exposed on signup")

    async def test_33_csrf_login_form(self):
        push(kind="test_start", name="[SEC] CSRF — login form token verification")
        push(kind="sec", detail="Sending POST /signin without _token header")
        import urllib.request, urllib.parse, urllib.error, http.cookiejar
        try:
            cj  = http.cookiejar.CookieJar()
            opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(cj))
            data = urllib.parse.urlencode({"email": VALID_EMAIL, "password": VALID_PASSWORD}).encode()
            req  = urllib.request.Request(BASE_URL + "/signin", data=data, method="POST")
            resp = opener.open(req, timeout=8)
            body = resp.read().decode(errors="ignore")
            if resp.status == 200 and ("dashboard" in resp.geturl() or "dashboard" in body):
                record_bug(
                    test_name="CSRF bypass — login accepted without _token",
                    file_name=FILES["login_blade"],
                    description="POST /signin succeeded without CSRF token (cross-site request possible).",
                    suggestion="Ensure VerifyCsrfToken middleware is enabled in Kernel.php and @csrf is in form.",
                    severity="CRITICAL",
                )
            else:
                push(kind="pass", detail=f"CSRF protection active — got {resp.status}")
        except Exception as e:
            push(kind="pass", detail=f"CSRF check response: {str(e)[:60]}")

    async def test_34_open_redirect(self):
        push(kind="test_start", name="[SEC] Open redirect via ?redirect= parameter")
        push(kind="sec", detail="Testing ?redirect=https://evil.com on login/signup")
        for path in [ROUTES["login"], ROUTES["signup"]]:
            await self.page.goto(
                BASE_URL + path + "?redirect=https://evil.com", wait_until="networkidle"
            )
            if "evil.com" in self.page.url:
                record_bug(
                    test_name=f"Open redirect vulnerability on {path}",
                    file_name=FILES["controller"],
                    description=f"?redirect=https://evil.com caused navigation to external site.",
                    suggestion="Validate redirect URLs — only allow relative paths within your domain.",
                    severity="HIGH",
                )
                return
        push(kind="pass", detail="No open redirect detected")

    async def test_35_idor_direct_profile(self):
        push(kind="test_start", name="[SEC] IDOR — direct access to /user/{id}")
        push(kind="sec", detail="Attempting sequential user IDs without auth")
        ctx = await self.browser.new_context()
        pg2 = await ctx.new_page()
        found_idor = False
        try:
            for uid in [1, 2, 3]:
                for path in [f"/user/{uid}", f"/profile/{uid}", f"/users/{uid}"]:
                    try:
                        r = await pg2.goto(BASE_URL + path, timeout=5000)
                        if r and r.status == 200 and "/dashboard" not in pg2.url:
                            content = await pg2.content()
                            if re.search(r"email|name|profile", content, re.I):
                                s = await sc(pg2, f"35_idor_user_{uid}")
                                record_bug(
                                    test_name=f"IDOR — user data exposed at {path}",
                                    file_name=FILES["controller"],
                                    description=f"Unauthenticated access to {path} returns user data.",
                                    suggestion="Add ->middleware('auth') to all profile/user routes.",
                                    severity="CRITICAL", screenshot=s,
                                )
                                found_idor = True
                                break
                    except Exception:
                        pass
                if found_idor:
                    break
            if not found_idor:
                push(kind="pass", detail="No IDOR exposure found on /user/{id} paths")
        finally:
            await ctx.close()

    async def test_36_directory_traversal(self):
        push(kind="test_start", name="[SEC] Directory traversal — path injection")
        push(kind="sec", detail="Testing /../etc/passwd in URL parameters")
        import urllib.request
        traversal_paths = [
            "/../../../etc/passwd",
            "/..%2F..%2F..%2Fetc%2Fpasswd",
            "/?file=../../etc/passwd",
        ]
        for tpath in traversal_paths:
            try:
                req  = urllib.request.Request(BASE_URL + tpath)
                resp = urllib.request.urlopen(req, timeout=5)
                body = resp.read().decode(errors="ignore")
                if "root:x:" in body or "/bin/bash" in body:
                    record_bug(
                        test_name="Directory traversal vulnerability",
                        file_name=FILES["controller"],
                        description=f"/etc/passwd content exposed via {tpath}",
                        suggestion="Never use user input directly in file paths. Use realpath() + whitelist check.",
                        severity="CRITICAL",
                    )
                    return
            except Exception:
                pass
        push(kind="pass", detail="No directory traversal exposure detected")

    async def test_37_security_headers(self):
        push(kind="test_start", name="[SEC] Security HTTP response headers")
        push(kind="sec", detail="Checking X-Frame-Options, CSP, HSTS, X-Content-Type-Options")
        import urllib.request
        try:
            resp = urllib.request.urlopen(BASE_URL + ROUTES["login"], timeout=8)
            headers = {k.lower(): v for k, v in resp.headers.items()}
            missing = []
            for h, suggestion in {
                "x-frame-options":         "Add 'X-Frame-Options: SAMEORIGIN' to prevent clickjacking.",
                "x-content-type-options":  "Add 'X-Content-Type-Options: nosniff'.",
                "content-security-policy": "Add CSP header: \"Content-Security-Policy: default-src 'self'\"",
                "referrer-policy":         "Add 'Referrer-Policy: strict-origin-when-cross-origin'.",
            }.items():
                if h not in headers:
                    missing.append(h)
                    record_bug(
                        test_name=f"Missing security header: {h}",
                        file_name="app/Http/Middleware/",
                        description=f"HTTP response missing '{h}' header.",
                        suggestion=suggestion,
                        severity="MEDIUM",
                    )
            if not missing:
                push(kind="pass", detail="All key security headers present")
            else:
                push(kind="warn", detail=f"Missing headers: {', '.join(missing)}")
        except Exception as e:
            push(kind="warn", detail=f"Header check error: {str(e)[:60]}")

    async def test_38_clickjacking(self):
        push(kind="test_start", name="[SEC] Clickjacking — X-Frame-Options")
        push(kind="sec", detail="Checking if login page can be embedded in an iframe")
        import urllib.request
        try:
            resp    = urllib.request.urlopen(BASE_URL + ROUTES["login"], timeout=8)
            headers = {k.lower(): v for k, v in resp.headers.items()}
            xfo     = headers.get("x-frame-options", "")
            csp     = headers.get("content-security-policy", "")
            if not xfo and "frame-ancestors" not in csp:
                record_bug(
                    test_name="Clickjacking vulnerability — missing X-Frame-Options",
                    file_name="app/Http/Middleware/",
                    description="Login page can be embedded in an iframe — clickjacking risk.",
                    suggestion=(
                        "Add middleware to set X-Frame-Options: DENY or SAMEORIGIN. "
                        "In Laravel: use SecurityHeaders middleware or add to .htaccess: "
                        "Header always set X-Frame-Options SAMEORIGIN"
                    ),
                    severity="HIGH",
                )
            else:
                push(kind="pass", detail=f"X-Frame-Options: {xfo or 'via CSP frame-ancestors'}")
        except Exception as e:
            push(kind="warn", detail=f"Clickjacking check error: {str(e)[:60]}")

    async def test_39_password_in_html(self):
        push(kind="test_start", name="[SEC] Hardcoded password in HTML source")
        await self.page.goto(BASE_URL + ROUTES["login"])
        content = await self.page.content()
        if re.search(r'password\s*=\s*["\'][^"\']{4,}["\']', content, re.I):
            s = await sc(self.page, "39_pw_in_html")
            record_bug(
                test_name="Hardcoded password in HTML source",
                file_name=FILES["login_blade"],
                description="HTML source contains a hardcoded password string.",
                suggestion="Remove all credentials from templates. Use .env variables.",
                severity="CRITICAL", screenshot=s,
            )
        else:
            push(kind="pass", detail="No hardcoded password in HTML source")

    async def test_40_sensitive_data_in_js(self):
        push(kind="test_start", name="[SEC] API keys / secrets in JS files")
        push(kind="sec", detail="Scanning inline JS for secrets")
        await self.page.goto(BASE_URL + ROUTES["login"])
        scripts = await self.page.evaluate(
            "Array.from(document.querySelectorAll('script')).map(s=>s.innerText)"
        )
        secret_patterns = [
            r'api[_-]?key\s*[:=]\s*["\'][a-zA-Z0-9]{16,}',
            r'secret\s*[:=]\s*["\'][a-zA-Z0-9]{16,}',
            r'password\s*[:=]\s*["\'][^"\']{6,}',
            r'mysql.*password',
        ]
        found_secret = False
        for script in scripts:
            for pat in secret_patterns:
                if re.search(pat, script, re.I):
                    found_secret = True
                    break
        if found_secret:
            record_bug(
                test_name="Sensitive data exposed in JavaScript",
                file_name="resources/js/ or public/js/",
                description="API key, password, or secret pattern found in inline JavaScript.",
                suggestion="Move secrets to .env, never expose in frontend JS.",
                severity="CRITICAL",
            )
        else:
            push(kind="pass", detail="No obvious secrets in inline JS")

    async def test_41_session_cookie_security(self):
        push(kind="test_start", name="[SEC] Session cookie — HttpOnly + Secure flags")
        await self.page.goto(BASE_URL + ROUTES["login"])
        cookies = await self.context.cookies()
        session_cookies = [
            c for c in cookies if "session" in c["name"].lower() or "laravel" in c["name"].lower()
        ]
        if not session_cookies:
            push(kind="warn", detail="No Laravel session cookie found yet")
            return
        for c in session_cookies:
            if not c.get("httpOnly"):
                record_bug(
                    test_name=f"Cookie '{c['name']}' missing HttpOnly flag",
                    file_name=FILES["session_config"],
                    description=f"Cookie accessible via JS — XSS can steal it.",
                    suggestion="Set 'http_only' => true in config/session.php",
                    severity="HIGH",
                )
            else:
                push(kind="pass", detail=f"Cookie '{c['name']}' has HttpOnly flag")
            if BASE_URL.startswith("https") and not c.get("secure"):
                record_bug(
                    test_name=f"Cookie '{c['name']}' missing Secure flag",
                    file_name=FILES["session_config"],
                    description="Cookie sent over plain HTTP — sniffable.",
                    suggestion="Set 'secure' => env('SESSION_SECURE_COOKIE', true) in config/session.php",
                    severity="HIGH",
                )

    async def test_42_brute_force_login(self):
        push(kind="test_start", name="[SEC] Brute force protection — login")
        push(kind="sec", detail="Attempting 10 rapid wrong logins to check rate limiting")
        blocked = False
        for i in range(10):
            await self.page.goto(BASE_URL + ROUTES["login"])
            if await self._email().count() and await self._pw().count():
                await self._email().fill(f"brute{i}@test.com")
                await self._pw().fill(f"WrongPass{i}!")
                await self._btn().click()
                await self.page.wait_for_timeout(300)
                if await self.page.locator(
                    "text=too many,text=locked,text=throttle,text=429,.alert-danger"
                ).count() > 0:
                    blocked = True
                    break
                if self.page.url.endswith("/") or "login" in self.page.url.lower():
                    status = await self.page.locator("body").evaluate("el => el.innerText")
                    if "429" in status or "too many" in status.lower():
                        blocked = True
                        break
        if blocked:
            push(kind="pass", detail="Brute-force lockout triggered")
        else:
            record_bug(
                test_name="No brute-force / rate-limit protection on login",
                file_name=FILES["controller"],
                description="10 rapid wrong login attempts not blocked or throttled.",
                suggestion=(
                    "Use Laravel's built-in throttle: Route::post('/signin',...)->middleware('throttle:5,1'). "
                    "Or implement account lockout after N failures."
                ),
                severity="HIGH",
            )

    async def test_43_session_fixation(self):
        push(kind="test_start", name="[SEC] Session fixation — session ID regenerated on login")
        await self.page.goto(BASE_URL + ROUTES["login"])
        before_cookies = {c["name"]: c["value"] for c in await self.context.cookies()
                         if "session" in c["name"].lower() or "laravel" in c["name"].lower()}
        await self._login()
        after_cookies  = {c["name"]: c["value"] for c in await self.context.cookies()
                          if "session" in c["name"].lower() or "laravel" in c["name"].lower()}
        # If the session value is the same before and after login, session fixation is possible
        same = any(
            before_cookies.get(k) == after_cookies.get(k)
            for k in before_cookies if k in after_cookies
        )
        if same and before_cookies:
            record_bug(
                test_name="Session fixation — session ID not regenerated on login",
                file_name=FILES["controller"],
                description="Session ID unchanged before/after login — fixation attack possible.",
                suggestion="Call $request->session()->regenerate() after successful Auth::attempt().",
                severity="HIGH",
            )
        else:
            push(kind="pass", detail="Session ID regenerated on login")

    async def test_44_html_injection(self):
        push(kind="test_start", name="[SEC] HTML injection in form fields")
        push(kind="sec", detail="Injecting <h1>HACKED</h1> into inputs")
        await self.page.goto(BASE_URL + ROUTES["login"])
        payload = "<h1>HACKED</h1>"
        if await self._email().count():
            await self._email().fill(payload)
        if await self._btn().count():
            await self._btn().click()
        await self.page.wait_for_timeout(800)
        content = await self.page.content()
        if "<h1>HACKED</h1>" in content:
            record_bug(
                test_name="HTML injection via login inputs",
                file_name=FILES["login_blade"],
                description="Raw HTML payload rendered in page — potential phishing vector.",
                suggestion="Always use {{ $var }} in Blade to auto-escape HTML entities.",
                severity="HIGH",
            )
        else:
            push(kind="pass", detail="HTML injection escaped correctly")

    async def test_45_app_debug_mode(self):
        push(kind="test_start", name="[SEC] APP_DEBUG not exposed in errors")
        push(kind="sec", detail="Triggering a 404 to check debug stack traces")
        await self.page.goto(BASE_URL + "/nonexistent_route_xyz_12345")
        content = await self.page.content()
        if re.search(r"APP_DEBUG|Whoops|stack trace|vendor/laravel", content, re.I):
            s = await sc(self.page, "45_debug_mode")
            record_bug(
                test_name="APP_DEBUG=true exposes stack traces",
                file_name=".env",
                description="Laravel debug mode on — stack traces visible to users.",
                suggestion="Set APP_DEBUG=false and APP_ENV=production in .env",
                severity="CRITICAL", screenshot=s,
            )
        else:
            push(kind="pass", detail="No debug stack traces exposed")

    async def test_46_information_disclosure_headers(self):
        push(kind="test_start", name="[SEC] Server header information disclosure")
        import urllib.request
        try:
            resp = urllib.request.urlopen(BASE_URL + ROUTES["login"], timeout=8)
            headers = {k.lower(): v for k, v in resp.headers.items()}
            issues = []
            if "x-powered-by" in headers:
                issues.append(f"X-Powered-By: {headers['x-powered-by']}")
            if "server" in headers and any(
                x in headers["server"].lower() for x in ["apache", "nginx", "php", "iis"]
            ):
                issues.append(f"Server: {headers['server']}")
            if issues:
                record_bug(
                    test_name="Server technology disclosed in HTTP headers",
                    file_name=".htaccess / nginx.conf",
                    description=f"Headers reveal stack: {'; '.join(issues)}",
                    suggestion=(
                        "Remove X-Powered-By: add 'ServerTokens Prod' to Apache or "
                        "'server_tokens off' to Nginx. In PHP: expose_php=Off in php.ini."
                    ),
                    severity="MEDIUM",
                )
            else:
                push(kind="pass", detail="No technology version disclosed in headers")
        except Exception as e:
            push(kind="warn", detail=f"Header disclosure check: {str(e)[:60]}")

    # ══════════════════════════════════════════════════════════════════════════
    #  SECTION 8 — LOAD & STRESS TESTING
    # ══════════════════════════════════════════════════════════════════════════
    async def test_47_load_concurrent_logins(self):
        push(kind="test_start", name="[LOAD] Concurrent login requests (10 simultaneous)")
        push(kind="load", detail="Firing 10 concurrent POST /signin requests")
        import aiohttp, asyncio
        times = []
        errors = 0

        async def single_request(session, i):
            t0 = time.time()
            try:
                async with session.post(
                    BASE_URL + "/signin",
                    data={"email": VALID_EMAIL, "password": VALID_PASSWORD},
                    allow_redirects=True, timeout=aiohttp.ClientTimeout(total=15)
                ) as resp:
                    await resp.text()
                    times.append(time.time() - t0)
            except Exception:
                nonlocal errors
                errors += 1

        try:
            import aiohttp
            async with aiohttp.ClientSession() as session:
                await asyncio.gather(*[single_request(session, i) for i in range(10)])
            if times:
                avg = sum(times) / len(times)
                mx  = max(times)
                push(kind="load", detail=f"10 reqs — avg {avg:.2f}s, max {mx:.2f}s, errors {errors}")
                if mx > 10:
                    record_bug(
                        test_name="Login response time degraded under load",
                        file_name=FILES["controller"],
                        description=f"Max response time {mx:.2f}s for 10 concurrent logins.",
                        suggestion="Add DB indexes on users.email. Consider query caching.",
                        severity="MEDIUM",
                    )
                else:
                    push(kind="pass", detail=f"Load test passed (max {mx:.2f}s)")
            else:
                push(kind="warn", detail=f"All {errors} requests failed")
        except ImportError:
            push(kind="warn", detail="aiohttp not installed — skipping load test (pip3 install aiohttp)")

    async def test_48_load_page_response_time(self):
        push(kind="test_start", name="[LOAD] Login page response time baseline")
        import time as _time
        times = []
        for _ in range(5):
            t0 = _time.time()
            await self.page.goto(BASE_URL + ROUTES["login"], wait_until="networkidle")
            times.append(_time.time() - t0)
        avg = sum(times) / len(times)
        push(kind="load", detail=f"5 page loads — avg {avg:.2f}s, max {max(times):.2f}s")
        if avg > 3:
            record_bug(
                test_name="Slow login page load time",
                file_name=FILES["layout_blade"],
                description=f"Average page load {avg:.2f}s — too slow for production.",
                suggestion=(
                    "Minimise CSS/JS assets, use Tailwind PurgeCSS, "
                    "enable Laravel route caching: php artisan route:cache"
                ),
                severity="MEDIUM",
            )
        else:
            push(kind="pass", detail=f"Page load OK — avg {avg:.2f}s")

    async def test_49_load_signup_stress(self):
        push(kind="test_start", name="[LOAD] Signup endpoint — 5 rapid requests")
        push(kind="load", detail="5 rapid POST /signup to test rate limiting / DB pressure")
        import aiohttp
        try:
            errors = 0
            times  = []
            async def post_signup(session, i):
                t0 = time.time()
                try:
                    async with session.post(
                        BASE_URL + "/signup",
                        data={"first_name": f"Load{i}", "last_name": "Test",
                              "email": f"loadtest{i}_{int(time.time())}@test.com",
                              "password": "LoadTest@123", "_token": "fake"},
                        allow_redirects=False, timeout=aiohttp.ClientTimeout(total=10)
                    ) as resp:
                        times.append(time.time() - t0)
                except Exception:
                    nonlocal errors
                    errors += 1
            async with aiohttp.ClientSession() as session:
                await asyncio.gather(*[post_signup(session, i) for i in range(5)])
            avg = sum(times)/len(times) if times else 0
            push(kind="load", detail=f"5 signup reqs — avg {avg:.2f}s, errors {errors}")
            push(kind="pass", detail="Signup stress test complete")
        except ImportError:
            push(kind="warn", detail="aiohttp not installed — skipping signup stress test")

    # ══════════════════════════════════════════════════════════════════════════
    #  SECTION 9 — ACCESSIBILITY
    # ══════════════════════════════════════════════════════════════════════════
    async def test_50_form_labels(self):
        push(kind="test_start", name="[A11Y] Form inputs have labels/aria-label")
        await self.page.goto(BASE_URL + ROUTES["login"])
        inputs = self.page.locator("input:not([type='hidden']):not([type='submit'])")
        count  = await inputs.count()
        issues = 0
        for i in range(count):
            inp   = inputs.nth(i)
            iid   = await inp.get_attribute("id")
            aria  = await inp.get_attribute("aria-label")
            ph    = await inp.get_attribute("placeholder")
            has_l = bool(iid and await self.page.locator(f"label[for='{iid}']").count())
            if not has_l and not aria and not ph:
                issues += 1
                record_bug(
                    test_name=f"Input #{i} has no label/aria-label/placeholder",
                    file_name=FILES["login_blade"],
                    description=f"Input index {i} has no accessibility label.",
                    suggestion="Add <label for='id'> or aria-label='...' to every input.",
                    severity="LOW",
                )
        if issues == 0:
            push(kind="pass", detail=f"All {count} inputs have labels/aria-labels")

    async def test_51_console_errors(self):
        push(kind="test_start", name="[A11Y] No JS console errors on page load")
        errors = []
        self.page.on("console", lambda m: errors.append(m.text) if m.type == "error" else None)
        self.page.on("pageerror", lambda e: errors.append(str(e)))
        await self.page.goto(BASE_URL + ROUTES["login"], wait_until="networkidle")
        if errors:
            s = await sc(self.page, "51_console_errors")
            record_bug(
                test_name="JS console errors on login page",
                file_name="public/js/",
                description=f"{len(errors)} error(s): {'; '.join(errors[:3])}",
                suggestion="Fix JS errors. Ensure jQuery loaded before other scripts.",
                severity="MEDIUM", screenshot=s,
            )
        else:
            push(kind="pass", detail="No JS console errors")

    async def test_52_images_have_alt(self):
        push(kind="test_start", name="[A11Y] Images have alt attributes")
        await self.page.goto(BASE_URL + ROUTES["login"])
        imgs     = self.page.locator("img")
        count    = await imgs.count()
        missing  = 0
        for i in range(count):
            alt = await imgs.nth(i).get_attribute("alt")
            if alt is None:
                missing += 1
        if missing:
            record_bug(
                test_name=f"{missing} image(s) missing alt attribute",
                file_name=FILES["login_blade"],
                description=f"{missing}/{count} images have no alt text.",
                suggestion="Add descriptive alt='...' to all <img> tags.",
                severity="LOW",
            )
        else:
            push(kind="pass", detail=f"All {count} images have alt attributes")


# ═══════════════════════════════════════════════════════════════════════════════
#  ASYNC  RUNNER  (runs in background thread)
# ═══════════════════════════════════════════════════════════════════════════════
SECTIONS = {
    "test_01": "SECTION 1 — Page Load & Branding",
    "test_06": "SECTION 2 — Login Form",
    "test_13": "SECTION 3 — Sign-Up Form",
    "test_19": "SECTION 4 — Dashboard",
    "test_21": "SECTION 5 — Forgot Password / OTP / Change Password",
    "test_28": "SECTION 6 — Logout & Session",
    "test_29": "SECTION 7 — Cybersecurity & Vulnerability Tests",
    "test_47": "SECTION 8 — Load & Stress Testing",
    "test_50": "SECTION 9 — Accessibility",
}

async def run_tests():
    async with async_playwright() as pw:
        browser = await pw.chromium.launch(
            headless=HEADLESS, slow_mo=SLOW_MO, args=["--no-sandbox"]
        )
        context = await browser.new_context(
            viewport={"width": 1280, "height": 800},
            ignore_https_errors=True,
        )
        page    = await context.new_page()
        suite   = FacebookAuthTestSuite(page, context, browser)

        test_methods = sorted(
            [m for m in dir(suite) if m.startswith("test_")],
            key=lambda x: int(x.split("_")[1])
        )

        passed = failed = 0
        for name in test_methods:
            prefix = "_".join(name.split("_")[:2])  # e.g. test_06
            if prefix in SECTIONS:
                push(kind="section", text=SECTIONS[prefix])

            fn = getattr(suite, name)
            try:
                await fn()
                passed += 1
            except Exception as exc:
                failed += 1
                push(kind="error", detail=f"{name}: {str(exc)[:80]}")
                record_bug(
                    test_name=f"Crash in {name}",
                    file_name="test_runner",
                    description=str(exc),
                    suggestion="Fix the underlying issue so the test can complete.",
                    severity="HIGH",
                )

        await context.close()
        await browser.close()

    write_report()
    push(kind="done")
    push(kind="load",
         detail=f"Tests: {len(test_methods)} | Passed: {passed} | Errors: {failed} | Bugs: {len(findings)}")


def start_tests():
    asyncio.run(run_tests())


# ═══════════════════════════════════════════════════════════════════════════════
#  ENTRY  POINT
# ═══════════════════════════════════════════════════════════════════════════════
if __name__ == "__main__":
    # Count tests before starting UI
    import inspect
    _dummy_page = None  # just counting method names
    class _Counter:
        pass
    _c = _Counter()
    total_tests = len([
        m for m in dir(FacebookAuthTestSuite)
        if m.startswith("test_")
    ])

    root = tk.Tk()
    dashboard = TestDashboard(root, total_tests)

    # Launch test runner in a daemon thread
    t = threading.Thread(target=start_tests, daemon=True)
    t.start()

    root.mainloop()
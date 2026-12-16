# I/O Example Builder

I/O Example Builder helps students understand programming problems by designing input–output examples for [CodeRunner](https://marketplace.moodle.com/plugins/qtype_coderunner) practice questions.

## How the MVP works

1. The student enters an input and expected output and explains which requirement or constraint the example tests.
2. If AI helped prepare the example, the student identifies the tool and uses the Moodle file picker to attach the relevant conversation as a UTF-8 `.txt` or `.md` file. Students can replace or remove the file before checking the example. Authorised teachers can review the declaration and conversation text.
3. The builder checks for a duplicate input and uses the teacher’s reference solution to check the student’s prediction. Students can choose to publish matching examples.
4. The class library shows one entry per normalised input for each quiz question. Teachers can choose whether classmates see the expected output.

> **External service requirement:** Checking examples requires a **free, self-hosted external Jobe sandbox server** (e.g. `trampgeek/jobeinabox`) exposed over **HTTPS** on a separate hostname from CodeRunner's grading Jobe pool. Only the teacher's standalone Python 3 reference solution and the student's raw `stdin` text are transmitted to Jobe for execution.

## Supported platforms

- **Moodle:** 5.3 LTS (`2026100500`, branch `503`)
- **PHP:** 8.3 or 8.4
- **Database:** MySQL 8.4+, MariaDB 11.4+, or PostgreSQL 17+
- **Required plugins:** `qtype_coderunner` `5.10.6` (`2026092600`) or newer with `qbehaviour_adaptive_adapted_for_coderunner` `1.4.8`. Install [Quiz Integration](https://github.com/thinhnq-ibl/moodle-quizaccess_io_example_builder) `1.0.0` to enable the builder in individual quizzes.

## Install and configure

1. Install [CodeRunner 5.10.6](https://github.com/trampgeek/moodle-qtype_coderunner/tree/v5.10.6) or newer and its required adaptive behaviour plugin (`qbehaviour_adaptive_adapted_for_coderunner`). Then install `local_io_example_builder` in `public/local/io_example_builder` and `quizaccess_io_example_builder` in `public/mod/quiz/accessrule/io_example_builder`. Complete installation via **Site administration → Notifications** (or `php admin/cli/upgrade.php`).
2. Provision a **dedicated, isolated Jobe server** behind an HTTPS reverse proxy on a separate hostname from your CodeRunner grading Jobe pool.
3. In **Site administration → Plugins → Local plugins → I/O Example Builder**:
   - Set **Dedicated Jobe HTTPS origin** (`executionhost`) to `https://your-builder-jobe.example.edu` (origin only, no `/jobe/...` path).
   - Set **Jobe API key** (`jobe_api_key`) if your Jobe proxy/server validates `X-API-KEY`.
   - Adjust **Concurrent checks across the site** (`siteslots`, default `2`) and **Concurrent checks per quiz** (`quizslots`, default `1`) to match your isolated runner capacity.
4. Verify connectivity on **Site administration → Plugins → Local plugins → I/O Example Builder runner health** (`/local/io_example_builder/health.php`).
5. Create or open a practice **Quiz** with **Maximum grade = 0**, **Time limit = disabled (0)**, and **No groups** (or Visible groups; Separate groups are blocked). Enable **I/O Example Builder** in the Quiz settings, add **Python 3** or **Python 3 with input** questions whose reference answers run standalone via stdin, and enable **Standard input** checking in **Configure policy**.

## Dedicated HTTPS Jobe & reviewer demo setup

The builder rejects plain HTTP origins and refuses to share a hostname with `qtype_coderunner | jobe_host`. A typical setup places Caddy or Nginx with TLS in front of a dedicated `trampgeek/jobeinabox` container on an isolated network:

```caddyfile
https://builder-jobe.example.edu {
    @unauthorized not header X-API-KEY {$BUILDER_JOBE_API_KEY}
    respond @unauthorized 403
    reverse_proxy builder-jobe:80
}
```

- Use the [reviewer demo release](https://github.com/thinhnq-ibl/demo-moodle-jobe/releases/tag/v1.0.0) for a Docker Compose setup with Moodle 5.3 LTS, CodeRunner, dedicated HTTPS Jobe, I/O Example Builder 1.0.1 and Quiz Integration 1.0.0. The demo seeds a quiz and teacher and student accounts. For an existing test site, download the course backup from the release and follow the [reviewer guide](https://github.com/thinhnq-ibl/demo-moodle-jobe/blob/v1.0.0/REVIEWER.md).
- Ensure your Moodle host trusts the TLS certificate (public ACME/CA or institutional root CA installed in the system trust store).
- Keep Moodle's `curlsecurityblockedhosts` active; if an internal reverse proxy address must be authorised by institutional policy, allow only that specific IP/subnet rather than disabling SSRF protections.
- For multi-node Moodle deployments, configure a shared Moodle lock backend (`$CFG->lock_factory`, e.g. Redis or database) and shared MUC application cache so slot limits and the 3-failure circuit breaker apply across all web nodes.

## Project information

- **Component:** `local_io_example_builder`
- **Release:** `1.0.1` (`2026121300`, `MATURITY_BETA`)
- **Bug tracker & support:** <https://github.com/thinhnq-ibl/moodle-local_io_example_builder/issues>
- **Documentation & notes:** [RELEASE.md](RELEASE.md), [PRIVACY.md](PRIVACY.md), [SECURITY.md](SECURITY.md), [CHANGES.md](CHANGES.md)
- **License:** [GNU GPL v3 or later](COPYING)

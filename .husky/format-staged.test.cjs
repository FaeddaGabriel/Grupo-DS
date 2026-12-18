const assert = require("node:assert/strict");
const { execFileSync } = require("node:child_process");
const fs = require("node:fs");
const os = require("node:os");
const path = require("node:path");
const test = require("node:test");

const formatter = path.join(__dirname, "format-staged.cjs");

function fixture(t) {
  const cwd = fs.mkdtempSync(path.join(os.tmpdir(), "sportsking-hook-"));
  t.after(() => fs.rmSync(cwd, { recursive: true, force: true }));
  const cmd = (args) =>
    execFileSync("git", args, {
      cwd,
      encoding: "utf8",
      stdio: ["ignore", "pipe", "pipe"],
    });
  const write = (name, value) => fs.writeFileSync(path.join(cwd, name), value);
  const read = (name) => fs.readFileSync(path.join(cwd, name), "utf8");
  const run = () =>
    execFileSync(process.execPath, [formatter], { cwd, stdio: "pipe" });
  cmd(["init", "-q"]);
  cmd(["config", "core.autocrlf", "false"]);
  fs.mkdirSync(path.join(cwd, "src"));
  return { cmd, write, read, run };
}

test("formats only staged blobs, including partial staging and paths with spaces", (t) => {
  const { cmd, write, read, run } = fixture(t);
  write("src/file with spaces.js", "const staged={enabled:true}\n");
  write("src/removed.js", "const removed = true;\n");
  write("src/unstaged.js", "const baseline = true;\n");
  cmd(["add", "--", "src"]);
  cmd([
    "-c",
    "user.name=Hook Test",
    "-c",
    "user.email=hook@example.test",
    "-c",
    "core.hooksPath=disabled-hooks",
    "commit",
    "-qm",
    "fixture",
  ]);
  write("src/file with spaces.js", "const staged={enabled:false}\n");
  cmd(["add", "--", "src/file with spaces.js"]);
  write("src/file with spaces.js", "const localOnly={keep:true}\n");
  write("src/unstaged.js", "const local={keep:true}\n");
  write("src/untracked.js", "const newFile={keep:true}\n");
  cmd(["rm", "--", "src/removed.js"]);

  run();

  assert.equal(
    cmd(["show", ":src/file with spaces.js"]),
    "const staged = { enabled: false };\n",
  );
  assert.equal(
    read("src/file with spaces.js"),
    "const localOnly={keep:true}\n",
  );
  assert.equal(read("src/unstaged.js"), "const local={keep:true}\n");
  assert.equal(read("src/untracked.js"), "const newFile={keep:true}\n");
  assert.equal(
    cmd(["diff", "--cached", "--name-status"]),
    "M\tsrc/file with spaces.js\nD\tsrc/removed.js\n",
  );
});

test("leaves the index unchanged when any staged file fails to format", (t) => {
  const { cmd, write, run } = fixture(t);
  write("src/a.js", "const valid={x:1}\n");
  write("src/z.js", "const = ;\n");
  cmd(["add", "--", "src"]);
  const before = cmd(["ls-files", "--stage"]);

  assert.throws(run, { status: 1 });
  assert.equal(cmd(["ls-files", "--stage"]), before);
});

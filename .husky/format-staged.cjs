const { execFileSync } = require("node:child_process");
const { existsSync } = require("node:fs");

function git(args, input) {
  return execFileSync("git", args, { input, maxBuffer: 32 * 1024 * 1024 });
}

async function formatStaged() {
  const paths = git([
    "diff",
    "--cached",
    "--name-only",
    "--no-renames",
    "--diff-filter=AMT",
    "-z",
    "--",
    "src/",
  ])
    .toString("utf8")
    .split("\0")
    .filter(Boolean);
  if (paths.length === 0) {
    return;
  }

  const prettier = require("prettier");
  const ignorePath = [".gitignore", ".prettierignore"].filter((path) =>
    existsSync(path),
  );
  const updates = [];
  for (const path of paths) {
    const entry = git([
      "--literal-pathspecs",
      "ls-files",
      "--stage",
      "-z",
      "--",
      path,
    ]);
    const [mode, oid] = entry.toString("utf8").split("\t", 1)[0].split(" ");
    if (mode !== "100644" && mode !== "100755") {
      continue;
    }

    const options = await prettier.resolveConfig(path, { editorconfig: true });
    const info = await prettier.getFileInfo(path, {
      ignorePath,
      plugins: options?.plugins,
    });
    if (info.ignored || (!info.inferredParser && !options?.parser)) {
      continue;
    }

    const staged = git(["cat-file", "blob", oid]).toString("utf8");
    const formatted = await prettier.format(staged, {
      ...options,
      filepath: path,
    });
    if (formatted !== staged) {
      const hash = git(["hash-object", "-w", "--stdin"], formatted)
        .toString()
        .trim();
      updates.push(mode + " " + hash + "\t" + path + "\0");
    }
  }

  // Wait for every formatter to succeed before changing the index.
  if (updates.length > 0) {
    git(["update-index", "-z", "--index-info"], updates.join(""));
  }
}

formatStaged().catch((error) => {
  console.error("Pre-commit: " + error.message);
  process.exitCode = 1;
});

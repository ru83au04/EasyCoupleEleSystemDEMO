export async function run(ctx) {
  // 1. 列出檔案
  const files = await ctx.tools.list_files({ path: "" });

  // 2. 選幾個關鍵檔案
  const candidates = files.filter(f =>
    f.match(/readme|package\.json|src/i)
  ).slice(0, 3);

  // 3. 讀內容
  const contents = await Promise.all(
    candidates.map(f => ctx.tools.read_file({ path: f }))
  );

  // 4. 用最少 token 組合結果（甚至不用 LLM）
  return {
    summary: contents.map((c, i) => ({
      file: candidates[i],
      excerpt: c.slice(0, 500)
    }))
  };
}

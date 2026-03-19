export default function Loading() {
  return (
    <section className="section-shell py-16">
      <div className="panel-muted animate-pulse">
        <div className="h-6 w-40 rounded-full bg-white/10" />
        <div className="mt-6 h-14 w-3/4 rounded-2xl bg-white/10" />
        <div className="mt-4 h-6 w-2/3 rounded-xl bg-white/10" />
      </div>
    </section>
  );
}

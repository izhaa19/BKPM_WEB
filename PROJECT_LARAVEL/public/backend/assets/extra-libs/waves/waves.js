!(function() {
    "use strict";
    function e(e) {
        return null !== e && e === e.window;
    }
    function t(e) {
        return e(e);
    }
    function n(e) {
        return e.ownerDocument.documentElement;
    }
    function i(e) {
        var t = e.getBoundingClientRect(),
            n = t.width || e.offsetWidth,
            i = t.height || e.offsetHeight;
        return { width: n, height: i };
    }
    function o(e, t, n) {
        var o = arguments.length > 3 && void 0 !== arguments[3] ? arguments[3] : { x: 0, y: 0 };
        var r = e.getBoundingClientRect(),
            s = r.width,
            a = r.height,
            l = { x: r.left + o.x, y: r.top + o.y },
            c = { x: l.x + s, y: l.y + a },
            u = { x: l.x, y: l.y },
            d = { x: c.x, y: c.y },
            p = { x: t.x, y: t.y },
            f = { x: n.x, y: n.y },
            h = { x: f.x, y: f.y },
            m = { x: h.x, y: h.y },
            v = { x: p.x, y: p.y },
            g = { x: v.x, y: v.y },
            y = Math.max(u.x, g.x),
            b = Math.min(c.x, m.x),
            w = Math.max(u.y, g.y),
            x = Math.min(c.y, m.y),
            S = b - y,
            k = x - w,
            T = S * k;
        return {
            left: y,
            top: w,
            right: b,
            bottom: x,
            width: S,
            height: k,
            area: T
        };
    }
    function r(e) {
        return (
            e &&
            e.ownerDocument &&
            e.ownerDocument.defaultView &&
            e.ownerDocument.defaultView.document &&
            e.ownerDocument.defaultView.document.documentElement
        );
    }
    function s(e) {
        return r(e) ? e.ownerDocument.defaultView : e;
    }
    function a(e, t) {
        var n = arguments.length > 2 && void 0 !== arguments[2] ? arguments[2] : { x: 0, y: 0 };
        var a = s(e),
            l = n,
            c = { scrollLeft: 0, scrollTop: 0 },
            u = { x: 0, y: 0 },
            d = r(e);
        return (
            d
                ? ((u = {
                      x: d.scrollLeft + t.x,
                      y: d.scrollTop + t.y
                  }),
                  (c = { scrollLeft: d.scrollLeft, scrollTop: d.scrollTop }))
                : e !== a &&
                  r(e) &&
                  ((u = {
                      x: e.scrollLeft + t.x,
                      y: e.scrollTop + t.y
                  }),
                  (c = { scrollLeft: e.scrollLeft, scrollTop: e.scrollTop })),
            o(e, l, u, c)
        );
    }
    function l(e) {
        var t = e.clientWidth,
            n = e.clientHeight;
        return 0 === t && 0 === n && r(e) && ((t = e.innerWidth), (n = e.innerHeight)), { width: t, height: n };
    }
    function c(e, t) {
        var n = e.ownerDocument.documentElement,
            i = a(e, t, { x: 0, y: 0 }),
            o = l(n),
            r = { scrollLeft: 0, scrollTop: 0 },
            s = { x: 0, y: 0 };
        return (
            r(e) ||
                e !== n ||
                !1 !== t.includeHidden ||
                ((r = {
                    scrollLeft: n.scrollLeft,
                    scrollTop: n.scrollTop
                }),
                (s = {
                    x: n.scrollLeft,
                    y: n.scrollTop
                })),
            o(i, { width: o.width, height: o.height }, r, s)
        );
    }
    function u(e) {
        var t = e.getBoundingClientRect(),
            n = t.width,
            i = t.height;
        return { width: n, height: i };
    }
    function d(e, t) {
        var n = e.ownerDocument.documentElement,
            i = a(e, t, { x: 0, y: 0 }),
            o = u(n),
            r = { scrollLeft: 0, scrollTop: 0 },
            s = { x: 0, y: 0 };
        return (
            r(e) ||
                e !== n ||
                !1 !== t.includeHidden ||
                ((r = {
                    scrollLeft: n.scrollLeft,
                    scrollTop: n.scrollTop
                }),
                (s = {
                    x: n.scrollLeft,
                    y: n.scrollTop
                })),
            o(i, { width: o.width, height: o.height }, r, s)
        );
    }
    function p(e, t) {
        var n = arguments.length > 2 && void 0 !== arguments[2] ? arguments[2] : { x: 0, y: 0 };
        return a(e, t, n);
    }
    function f(e, t) {
        var n = arguments.length > 2 && void 0 !== arguments[2] ? arguments[2] : { x: 0, y: 0 };
        return c(e, t, n);
    }
    function h(e, t) {
        var n = arguments.length > 2 && void 0 !== arguments[2] ? arguments[2] : { x: 0, y: 0 };
        return d(e, t, n);
    }
    function m(e, t) {
        var n = arguments.length > 2 && void 0 !== arguments[2] ? arguments[2] : { x: 0, y: 0 };
        return p(e, t, n);
    }
    function v(e) {
        var t = e.ownerDocument.documentElement,
            n = i(e),
            o = { width: t.clientWidth, height: t.clientHeight },
            r = { scrollLeft: 0, scrollTop: 0 };
        return (
            r(e) ||
                e !== t ||
                !1 !== !0 ||
                ((r = {
                    scrollLeft: t.scrollLeft,
                    scrollTop: t.scrollTop
                }),
                (s = {
                    x: t.scrollLeft,
                    y: t.scrollTop
                })),
            o(n, { width: o.width, height: o.height }, r, s)
        );
    }
    var g = { compute: f, computeWithOffset: h, getOffsetRect: m, getClientRect: v };
    "undefined" != typeof window && (window.Waves = g), (module.exports = g);
})();
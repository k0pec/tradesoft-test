FROM fluent/fluentd-kubernetes-daemonset:v1.20-debian-syslog-1 AS builder

USER root

RUN apt-get update && \
    apt-get install -y --no-install-recommends \
        build-essential \
        libmariadb-dev \
        libmariadb-dev-compat && \
    # fluent-gem сам установит плагин в правильный GEM_HOME
    fluent-gem install fluent-plugin-mysql --no-document && \
    # Удаляем сборочные зависимости, чтобы уменьшить слой
    apt-get purge -y build-essential && \
    apt-get autoremove -y && \
    rm -rf /var/lib/apt/lists/* /root/.gem

FROM fluent/fluentd-kubernetes-daemonset:v1.20-debian-syslog-1

USER root

RUN apt-get update && \
    apt-get install -y --no-install-recommends libmariadb3 && \
    rm -rf /var/lib/apt/lists/*

COPY --from=builder /fluentd/vendor/bundle/ruby/3.4.0 /fluentd/vendor/bundle/ruby/3.4.0

# Явно задаём PATH и переменные GEM (в образе уже установлены, но на всякий случай)
ENV PATH=/fluentd/vendor/bundle/ruby/3.4.0/bin:$PATH \
    GEM_HOME=/fluentd/vendor/bundle/ruby/3.4.0 \
    GEM_PATH=/fluentd/vendor/bundle/ruby/3.4.0

USER fluent